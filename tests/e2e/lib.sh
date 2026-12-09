#!/usr/bin/env bash
# Helpers para testar o Podoficha com curl
BASE=${BASE:-http://localhost:8765}
JAR=${JAR:-/tmp/pf_jar.txt}
token() { curl -s -b "$JAR" -c "$JAR" "$BASE$1" | grep -o 'name="_csrfToken"[^>]*value="[^"]*"' | head -1 | sed 's/.*value="//;s/"$//'; }
login() { rm -f "$JAR"; local t; t=$(token /); curl -s -b "$JAR" -c "$JAR" -o /dev/null -w "%{http_code} %{redirect_url}\n" --data-urlencode "_csrfToken=$t" --data-urlencode "email=$1" --data-urlencode "password=$2" "$BASE/"; }
get() { curl -s -b "$JAR" -c "$JAR" -o /tmp/pf_body.html -w "%{http_code} %{redirect_url}\n" "$BASE$1"; }
post() { local url=$1; shift; local t; t=$(token "${FORMPAGE:-$url}"); curl -s -b "$JAR" -c "$JAR" -o /tmp/pf_body.html -w "%{http_code} %{redirect_url}\n" --data-urlencode "_csrfToken=$t" "$@" "$BASE$url"; }
