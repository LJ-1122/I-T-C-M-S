<?php

namespace App\Models;

use App\Enums\CompanyRole;
use App\Tenancy\CurrentTenant;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int $role_id
 * @property int|null $team_id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property Carbon|null $temporary_password_expires_at
 * @property string|null $google_id
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'google_id', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'temporary_password_expires_at' => 'datetime',
            /* @chisel-2fa */
            'two_factor_confirmed_at' => 'datetime',
            /* @end-chisel-2fa */
        ];
    }

    /**
     * Sign-in lowercases the email it looks up, so the stored email is always
     * lowercase too, however the user was created.
     *
     * @return Attribute<string, string>
     */
    protected function email(): Attribute
    {
        return Attribute::make(set: fn (string $value): string => Str::lower($value));
    }

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * The team of a technician.
     *
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * The team that a Follow-up leads.
     *
     * @return HasOne<Team, $this>
     */
    public function ledTeam(): HasOne
    {
        return $this->hasOne(Team::class, 'follow_up_id');
    }

    /**
     * The role loaded by companyRole(), kept so that it is read only once.
     */
    private ?CompanyRole $companyRole = null;

    /**
     * The user's company role, or null for a role that is not one of the three.
     *
     * This reads only the role's name instead of loading the relation, so the
     * role is not added to the user data that Inertia shares with the browser.
     */
    public function companyRole(): ?CompanyRole
    {
        return $this->companyRole ??= CompanyRole::tryFrom((string) $this->role()->value('name'));
    }

    public function hasRole(CompanyRole $role): bool
    {
        return $this->companyRole() === $role;
    }

    /**
     * An account that a Company Admin creates and manages.
     */
    public function isStaff(): bool
    {
        return in_array($this->companyRole(), [CompanyRole::FollowUp, CompanyRole::Technician], true);
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function withCompanyRole(Builder $query, CompanyRole ...$roles): void
    {
        $query->whereHas('role', fn (Builder $role) => $role->whereIn('name', $roles));
    }

    /**
     * Only the users of the current company. The users table has no global
     * scope, because one on the sign-in model breaks loading the signed-in
     * user, so every list of users must use this filter.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function inCurrentTenant(Builder $query): void
    {
        $query->where($this->qualifyColumn('tenant_id'), app(CurrentTenant::class)->id());
    }

    /**
     * A user in a URL, such as /staff/{user}, must belong to the current
     * company. Another company's user gives 404.
     *
     * @param  Model|Relation<self, Model, mixed>  $query
     * @param  mixed  $value
     * @param  string|null  $field
     * @return Builder<self>|Relation<self, Model, mixed>
     */
    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        return parent::resolveRouteBindingQuery($query, $value, $field)
            ->where($this->qualifyColumn('tenant_id'), app(CurrentTenant::class)->id());
    }
}
