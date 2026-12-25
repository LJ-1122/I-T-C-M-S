<?php

namespace Tests\Feature\Auth;

use App\Enums\CompanyRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Testing\TestResponse;
use Laravel\Fortify\Features;
use Laravel\Passkeys\Passkeys;
use OpenSSLAsymmetricKey;
use ParagonIE\ConstantTime\Base64UrlSafe;
use Symfony\Component\HttpFoundation\Response;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * Saves a passkey and signs in with it, with a real key pair in place of the
 * phone, so that an update of the WebAuthn packages is tested as well.
 */
class PasskeySignInTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    private const USER_PRESENT_AND_VERIFIED = 0x05;

    private const NEW_KEY_INCLUDED = 0x40;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::passkeys());
    }

    public function test_a_saved_passkey_signs_its_user_in(): void
    {
        $saved = [];

        foreach (CompanyRole::cases() as $role) {
            $user = $this->userInTenant($role);
            $saved[] = [$user, ...$this->savePasskey($user)];
        }

        foreach ($saved as [$user, $id, $key]) {
            $this->signIn($user, $id, $key)->assertOk();

            $this->assertAuthenticatedAs($user, 'web');
            $this->assertNotNull($user->passkeys()->sole()->last_used_at);

            $this->signOut();
        }
    }

    public function test_a_signature_from_another_key_is_refused(): void
    {
        $user = $this->userInTenant();
        [$id, $key] = $this->savePasskey($user);

        $this->signIn($user, $id, $this->newKey())->assertUnprocessable()->assertJsonValidationErrors('credential');
        $this->assertGuest('web');

        // The same request with the right key works, so the signature was the reason.
        $this->signIn($user, $id, $key)->assertOk();
    }

    public function test_a_list_in_place_of_the_id_of_a_passkey_is_refused(): void
    {
        $this->postJson(route('passkey.login'), ['credential' => ['id' => ['x']]])->assertUnprocessable()->assertJsonValidationErrors('credential.id');
    }

    /**
     * @return array{string, OpenSSLAsymmetricKey}
     */
    private function savePasskey(User $user): array
    {
        $id = random_bytes(16);
        $key = $this->newKey();

        $challenge = $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->getJson(route('passkey.registration-options'))
            ->assertOk()
            ->json('options.challenge');

        $authenticatorData = $this->authenticatorData(self::USER_PRESENT_AND_VERIFIED | self::NEW_KEY_INCLUDED)
            .str_repeat("\0", 16)
            .pack('n', strlen($id)).$id
            .$this->publicKey($key);

        // CBOR: {"fmt": "none", "attStmt": {}, "authData": ...}
        $attestation = "\xA3\x63fmt\x64none\x67attStmt\xA0\x68authData\x58".chr(strlen($authenticatorData)).$authenticatorData;

        $this->postJson(route('passkey.store'), [
            'name' => 'Phone',
            'credential' => $this->credential($id, [
                'clientDataJSON' => $this->clientData('webauthn.create', $challenge),
                'attestationObject' => $attestation,
            ]),
        ])->assertSuccessful();

        $this->signOut();

        return [$id, $key];
    }

    /**
     * @return TestResponse<Response>
     */
    private function signIn(User $user, string $id, OpenSSLAsymmetricKey $key): TestResponse
    {
        $challenge = $this->getJson(route('passkey.login-options'))->assertOk()->json('options.challenge');

        $clientData = $this->clientData('webauthn.get', $challenge);
        $authenticatorData = $this->authenticatorData(self::USER_PRESENT_AND_VERIFIED);

        openssl_sign($authenticatorData.hash('sha256', $clientData, true), $signature, $key, OPENSSL_ALGO_SHA256);

        return $this->postJson(route('passkey.login'), [
            'credential' => $this->credential($id, [
                'clientDataJSON' => $clientData,
                'authenticatorData' => $authenticatorData,
                'signature' => $signature,
                'userHandle' => $user->getPasskeyUserHandle(),
            ]),
        ]);
    }

    private function signOut(): void
    {
        Auth::guard('web')->logout();
        $this->assertGuest('web');
    }

    private function newKey(): OpenSSLAsymmetricKey
    {
        // An empty settings file, because PHP on Windows stops when it does not find its own.
        $settings = tmpfile();

        $key = openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name' => 'prime256v1',
            'config' => stream_get_meta_data($settings)['uri'],
        ]);
        $this->assertInstanceOf(OpenSSLAsymmetricKey::class, $key, (string) openssl_error_string());

        return $key;
    }

    /**
     * The public key as an authenticator writes it: a CBOR map for ES256 on P-256.
     */
    private function publicKey(OpenSSLAsymmetricKey $key): string
    {
        ['x' => $x, 'y' => $y] = openssl_pkey_get_details($key)['ec'];

        return "\xA5\x01\x02\x03\x26\x20\x01"
            ."\x21\x58\x20".str_pad($x, 32, "\0", STR_PAD_LEFT)
            ."\x22\x58\x20".str_pad($y, 32, "\0", STR_PAD_LEFT);
    }

    private function authenticatorData(int $flags): string
    {
        return hash('sha256', Passkeys::relyingPartyId(), true).chr($flags).pack('N', 0);
    }

    private function clientData(string $type, string $challenge): string
    {
        return json_encode([
            'type' => $type,
            'challenge' => $challenge,
            'origin' => Passkeys::allowedOrigins()[0],
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @param  array<string, string>  $response
     * @return array<string, mixed>
     */
    private function credential(string $id, array $response): array
    {
        return [
            'id' => Base64UrlSafe::encodeUnpadded($id),
            'rawId' => Base64UrlSafe::encodeUnpadded($id),
            'type' => 'public-key',
            'response' => array_map(Base64UrlSafe::encodeUnpadded(...), $response),
        ];
    }
}
