#!/usr/bin/env python3
"""Submit up to 10 milliondollarmedia.us URLs to the Google Indexing API (URL_UPDATED).

Usage: python3 seo-ops/indexing.py URL [URL ...]
Key: service account JSON read only from the env var GOOGLE_INDEXER_KEY (never printed, logged or committed).
Sent history: seo-ops/indexing-sent.json (URL -> last sent date) so a URL is not resent within 7 days.
Exit codes: 0 ok, 2 key missing, 3 stopped on 403, 4 stopped on 429.
"""
import datetime
import json
import os
import sys

import requests

HOST = "https://milliondollarmedia.us/"
HIST = os.path.join(os.path.dirname(os.path.abspath(__file__)), "indexing-sent.json")
MAX = 10


def main(urls):
    raw = os.environ.get("GOOGLE_INDEXER_KEY")
    if not raw:
        print("SKIP: GOOGLE_INDEXER_KEY is not set")
        return 2
    from google.oauth2 import service_account
    from google.auth.transport.requests import Request

    creds = service_account.Credentials.from_service_account_info(
        json.loads(raw), scopes=["https://www.googleapis.com/auth/indexing"]
    )
    creds.refresh(Request())
    hist = json.load(open(HIST)) if os.path.exists(HIST) else {}
    today = datetime.date.today()
    sent = 0
    for u in urls:
        if sent >= MAX:
            break
        if not u.startswith(HOST):
            print(f"SKIP {u}: not this site")
            continue
        last = hist.get(u)
        if last and (today - datetime.date.fromisoformat(last)).days < 7 and "--force" not in sys.argv:
            print(f"SKIP {u}: sent {last}")
            continue
        r = requests.post(
            "https://indexing.googleapis.com/v3/urlNotifications:publish",
            headers={"Authorization": "Bearer " + creds.token},
            json={"url": u, "type": "URL_UPDATED"},
            timeout=30,
        )
        print(f"{r.status_code} {u}")
        if r.status_code == 403:
            print("STOP: 403. The service account needs Owner access to this site in Search Console.")
            json.dump(hist, open(HIST, "w"), indent=1)
            return 3
        if r.status_code == 429:
            print("STOP: 429 quota reached for today.")
            json.dump(hist, open(HIST, "w"), indent=1)
            return 4
        if r.status_code == 200:
            hist[u] = today.isoformat()
            sent += 1
    json.dump(hist, open(HIST, "w"), indent=1)
    return 0


if __name__ == "__main__":
    sys.exit(main([a for a in sys.argv[1:] if not a.startswith("--")]))
