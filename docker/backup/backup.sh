#!/bin/sh
# DATABASE_URL  the database to save
# BUCKET_URL    the address of a private S3-compatible bucket, with its name
# BUCKET_REGION, BUCKET_KEY_ID, BUCKET_SECRET
set -eu

: "${DATABASE_URL:?}" "${BUCKET_URL:?}" "${BUCKET_REGION:?}" "${BUCKET_KEY_ID:?}" "${BUCKET_SECRET:?}"

name="$(date -u +%Y-%m-%d-%H%M%S).dump"
file="/tmp/$name"

pg_dump --format=custom --no-owner --no-privileges --file="$file" "$DATABASE_URL"

# A copy that cannot be read back is not a backup.
pg_restore --list "$file" | grep -q 'TABLE DATA public users '

# The keys go through standard input, so they never show in the list of processes.
status="$(printf 'user = "%s:%s"\n' "$BUCKET_KEY_ID" "$BUCKET_SECRET" |
    curl --config - --fail --silent --show-error --max-time 600 --retry 3 \
        --output /dev/null --write-out '%{http_code}' \
        --aws-sigv4 "aws:amz:$BUCKET_REGION:s3" --upload-file "$file" "$BUCKET_URL/$name")"

# curl does not count a redirect as an error, but then nothing was saved.
if [ "$status" != 200 ]; then
    echo "The bucket answered $status, so $name was not saved." >&2
    exit 1
fi

echo "Saved $name ($(wc -c < "$file") bytes)"
