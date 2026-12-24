# A daily job: it saves one copy of the database in a private bucket, then stops.
# Use the major version of the server, because an older pg_dump refuses a newer server.
FROM postgres:18-alpine

RUN apk add --no-cache curl

COPY --chmod=755 backup.sh /usr/local/bin/backup

USER postgres

ENTRYPOINT ["backup"]
