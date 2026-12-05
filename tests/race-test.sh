#!/usr/bin/env bash
# Fires 20 bookings for the SAME slot at the same instant.
# Pass = exactly one 201, the rest 409. Run against a local copy, never a client's live site.
# Usage: tests/race-test.sh http://localhost:8000 2026-12-07 10:00
set -u
URL=${1:?base url} DATE=${2:?date YYYY-MM-DD} TIME=${3:?time HH:MM}

for i in $(seq 1 20); do
  curl -s -o /dev/null -w '%{http_code}\n' -X POST "$URL/api.php" \
    -H 'Content-Type: application/json' \
    -d "{\"name\":\"Racer $i\",\"phone\":\"09171234567\",\"service\":\"haircut\",\"date\":\"$DATE\",\"time\":\"$TIME\"}" &
done | sort | uniq -c
wait
