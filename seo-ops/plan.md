# SEO plan: milliondollarmedia.us

Updated 23 Dec 2026. Source: Search Console URL Inspection (API) for all 190 sitemap URLs, run 23 Dec.

## Index status of sitemap URLs (190)

| Status | URLs |
|---|---|
| Submitted and indexed | 143 |
| Crawled, currently not indexed | 13 |
| Discovered, currently not indexed | 16 |
| URL is unknown to Google | 18 |

Noindex check: 0 of 190 sitemap URLs carry noindex, so nothing needs removing from the sitemap. The noindex URLs in Search Console are intentional: case study pages outside the 94 indexable set (owner-approved cleanup, 17 Dec) and the 12 WooCommerce product pages. They are not in the sitemap.

The Search Console "Crawled, currently not indexed" report (34) also counts URLs outside the sitemap (old case pages, parameter URLs). The API can only inspect URLs one by one, so the list below covers sitemap URLs only.

### Crawled, currently not indexed (13)

| URL | Last crawl | Note |
|---|---|---|
| /agency-owners/ | 2026-11-18 | not recrawled since November |
| /ai-video-marketing-strategies-and-tools/ | 2026-11-21 | not recrawled since November |
| /future-of-ai-in-content-marketing/ | 2026-12-10 |  |
| /home-service-business/ | 2026-11-18 | not recrawled since November |
| /hvac-video-marketing-los-angeles/ | 2026-12-19 |  |
| /hvac-video-marketing-services/ | 2026-11-18 | not recrawled since November |
| /mva/ | 2026-11-18 | not recrawled since November |
| /roofing-video-marketing-services/ | 2026-11-18 | not recrawled since November |
| /saas/ | 2026-11-18 | not recrawled since November |
| /solar/ | 2026-11-18 | not recrawled since November |
| /video-marketing-for-roofing-business/ | 2026-11-30 | not recrawled since November |
| /video-production-for-marketing-guide/ | 2026-12-07 |  |
| /white-label-video-marketing-services/ | 2026-09-20 | not recrawled since November |

### Discovered, currently not indexed (16)

- /ad-creative-agency/
- /content-creation-agency/
- /how-long-should-a-video-ad-be/
- /international/
- /plumbing-video-production/
- /social-media-video-production/
- /video-production/
- /video-production/austin-tx/
- /video-production/denver-co/
- /video-production/las-vegas-nv/
- /video-production/new-jersey/
- /video-production/san-diego-ca/
- /video-production/san-francisco-ca/
- /video-production/seattle-wa/
- /video-production/tampa-fl/
- /video-production/texas/

### Unknown to Google (18)

- /animated-video-production/
- /creative-strategist/
- /how-to-write-a-video-ad-script/
- /shot-list-template/
- /sizzle-reel/
- /strategic-video-marketing-for-coaches/
- /testimonial-video-ads/
- /video-production/atlanta-ga/
- /video-production/california/
- /video-production/chicago-il/
- /video-production/dallas-tx/
- /video-production/florida/
- /video-production/houston-tx/
- /video-production/miami-fl/
- /video-production/new-york-ny/
- /video-production/orlando-fl/
- /video-production/phoenix-az/
- /video-production/san-antonio-tx/

Action: owner requests indexing in Search Console (URL Inspection, Request indexing) for the unknown and discovered pages, about 10 a day. IndexNow is sent on every deploy. No Google Indexing API.

## 7-day edit lock (no page edited twice in 7 days, except bug fixes and internal links)

| Page | Last edit | Free to edit from | Planned work |
|---|---|---|---|
| /what-is-a-vsl/ | 18 Dec | 25 Dec | direct answer, examples, link to /vsl-production/ |
| /vsl-production/ ("vsl cost", "vsl price") | 18 Dec | 25 Dec | price table from published prices |
| /commercial-video-production/ | 18 Dec | 25 Dec | process, packages, portfolio, FAQ |
| /video-ad-production/ | 18 Dec | 25 Dec | process, packages, portfolio, FAQ |
| /video-ad-cost-calculator/ | 23 Dec | 30 Dec | done 23 Dec: how-to steps, 3 FAQs |

## Next candidates (position 4 to 30, by impressions)

- /video-ad-specs/ (post 5065, last edit 11 Dec): "instagram video ad specs" 23.4, "youtube shorts ad specs" 12.5, "youtube ad specs" 20. Needs specs checked against each platform's own help pages before editing.
- /case-studies/ (position 23), /case-studies/lead-generation/ (17.2), /ugc-ads-examples/ (23.4, hero edit 21 Dec, free 28 Dec).

## Dropped pages and sitemap dates (found 25 Dec)
- /commercial-video-production/ (about 100 impr a day, "commercial video production" pos 41) fell to 0 on 2 Dec; /video-ad-production/ (about 40 a day, pos 14 to 25) fell to 0 on 6 Dec; /ctv-ads/ (about 35 a day, pos 20 to 24) fell to 0 on 14 Dec.
- All three stay indexed and self-canonical, but Google had not recrawled them since 25 Nov, 29 Nov and 6 Dec, so it never saw the 17 to 18 Dec upgrades.
- Generic "video ad production", "advertising video production", "sales video production" queries now show /video-production/los-angeles-ca/ at pos 43 to 60 instead of the guide at pos 14 (wrong page chosen, much lower).
- Cause found: sitemap lastmod only moves when a page is saved in WordPress. Code changes (mu-plugin) never updated it, so the sitemap told Google these pages were unchanged since November (portfolio since July).
- Fix 25 Dec: resaved 16 pages whose content changed in code (no content change), lastmod now 25 Dec, IndexNow sent.
- RULE for every run from now: after deploying a code change to a page, resave that page through the REST API (POST {"status":"publish"}) so its sitemap lastmod is current, then IndexNow.
- Watch: if the 3 pages are not recrawled by 1 Jan, request indexing in Search Console (owner) or use the Indexing API once the key is set. Then judge whether the LA page still takes the generic queries.

## Indexing fixes (owner approved via his other session, 26 Dec; checked here 26 Dec 16:40 UTC)
- 8 money pages not in Google. URL Inspection: Discovered, not indexed = /video-production/, /content-creation-agency/, /animated-video-production/, /testimonial-video-ads/, /plumbing-video-production/. Unknown to Google = /sizzle-reel/, /social-media-video-production/, /creative-strategist/.
- Homepage links today: 1 each (0 to /creative-strategist/).
- TODO (next runs, links only): add contextual text links to these 8 from the homepage body and from indexed blog posts that rank (what-is-a-vsl, video-ad-specs, how-much-do-video-ads-cost, video-ad-production, etc.), 2 to 3 links in per page, natural anchors, one main keyword each. Then the ~20 not-indexed /video-production/ city and state pages.
- RULE CHANGE (replaces the 25 Dec resave rule): resave a page only when its own visible content changed in that run (text, FAQ, sections). Do NOT resave for links-only or date-only changes. A date must follow a real content change.
- Info only, owner decides: Google crawled but did not index /solar/, /saas/, /mva/, /agency-owners/, /home-service-business/, /hvac-video-marketing-services/, /roofing-video-marketing-services/, /video-marketing-for-roofing-business/, /ai-video-marketing-strategies-and-tools/, /future-of-ai-in-content-marketing/. No redirect, noindex or deletion without asking.

## Queue
- 30 Dec: /video-ad-cost-calculator/ unlocks. "cost per 3-second video view" 22 impr @30.2: add a short real answer only if the page lacks it. DONE 30 Dec: already answered on page.
