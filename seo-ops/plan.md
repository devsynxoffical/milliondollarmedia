# SEO plan: milliondollarmedia.us

## Day 0 audit under prompt v2 (2 Jan 2027)

Sources: crawl of all 191 sitemap URLs plus 160 internal link targets outside the sitemap (2 Jan), Search Console 30 Sep to 30 Dec 2026 (seo-ops/data/), Lighthouse 12 mobile run locally (PageSpeed API quota was used up), URL Inspection from 23 Dec and 1 Jan. Page list: seo-ops/pages.csv. Keyword map: seo-ops/keywords.csv.

Baseline (3 months, 30 Sep to 30 Dec): 112 clicks, 8,620 impressions. Desktop 88 clicks at position 28.1, mobile 24 clicks at 16.3. USA 84 clicks from 7,141 impressions. Last 28 days (from the v2 prompt): 69 clicks, 6,199 impressions, CTR 1.11%, position 25.8.

### 4.3 Technical findings

| Check | Result |
|---|---|
| Status codes | 191 of 191 sitemap URLs return 200, no redirect chains. 160 internal targets outside the sitemap: 158 return 200 (noindexed case studies, /bookcall/, author page, all intentional), 2 return 301 (see fix T1). |
| robots.txt | OK. AI crawlers (GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot, Google-Extended, ClaudeBot, Claude-SearchBot) allowed, sitemap_index.xml referenced. |
| Sitemap | 191 URLs (25 posts, 71 pages, 94 case studies, 1 KML). None noindexed, none redirected. lastmod moves on page save. |
| Canonical and meta robots | All 190 HTML pages self-canonical, none noindex. |
| Titles | None missing, none duplicate, none over 60 characters. |
| Descriptions | None missing or duplicate. 2 over 160: /what-is-a-vsl/ (161), /case-studies/lead-generation/ (162). |
| H1 | Exactly one H1 on all 190 pages. Home H1 is "VIDEO AD AGENCY FOR BRANDS." (no brand name, fine for the agency keyword). H1 misses the main keyword on /ctv-ads/, /video-production/, /testimonial-video-ads/, /case-studies/, /case-studies/ecommerce/. |
| Links | Nav, footer and body links are in server HTML. No orphan pages. No generic anchors ("click here", "read more"). Money pages with fewer than 5 in-content links in: /tiktok-video-ads/ (6 total, all in content), /youtube-video-ads/ (6), /vsl-production/ (7 in content), /video-marketing-agency/ (7 in content), /ad-creative-agency/ (8). |
| Schema | All JSON-LD parses. Organization on every page, FAQPage on 181, BreadcrumbList on 189, Service on 58, Article on 163. MarketingAgency on home has legalName and 5 sameAs profiles. No founder Person schema. |
| Duplicate and thin | Case studies: all 94 share over 40% of text with the group and have under 600 unique words (short post plus shared template). City and state pages: 20 of 21 over 40% shared; 4 state pages under 600 unique words (Florida 413, New Jersey 450, California 456, Texas 472). Country pages: 5 of 5 over 40% shared, 858 to 1,070 unique words. |
| NAP | Same name, Sheridan WY address, +1 (331) 284-3670 and email on home, /contact/, a state page, schema and llms.txt. Google Business Profile details needed from owner to compare. |
| llms.txt | Live, updated January 2027, lists prices, case study counts, main pages and profiles. |

Lighthouse mobile (lab, local, Vimeo embeds blocked by this sandbox so the home result is pessimistic):

| Page | Score | LCP | CLS | TBT |
|---|---|---|---|---|
| / | 50 | 13.8 s | 0.008 | 270 ms |
| /video-ad-production/ | 58 | 6.3 s | 0.002 | 130 ms |
| /vsl-production/ | 55 | 6.7 s | 0.001 | 210 ms |
| /ugc-ad-agency/ | 54 | 6.6 s | 0.001 | 260 ms |
| /video-ad-agency/ | 56 | 6.6 s | 0.023 | 180 ms |
| /commercial-video-production/ | 52 | 6.9 s | 0.008 | 300 ms |

Main cause on every page: render-blocking jQuery, jquery-migrate, mdm-sections.css, several Elementor CSS files and 3 to 4 Google font CSS files (estimated 3.2 to 5.2 s). font-display is fine. The header logo has no width and height. Home transfers 2.1 MB.

### Cannibalisation (queries with 2 or more URLs)

| Query | Pages (impressions at position) | Keep |
|---|---|---|
| video ad production | /video-ad-production/ 69 at 14; /commercial-video-production/ 28 at 37; LA page 65 at 54.9 | /video-ad-production/ |
| advertising video production | /video-ad-production/ 41 at 37.3; LA page 62 at 66.4 | /video-ad-production/ |
| sales video production | LA page 129 at 40.6; /commercial-video-production/ 5 at 35.6 | /commercial-video-production/ |
| lead generation case studies | /case-studies/ 40 at 20.5; /case-studies/lead-generation/ 15 at 40.1 | /case-studies/lead-generation/ |
| video ads agency | /video-marketing-agency/ 32 at 28.7; country pages | /video-ad-agency/ |

Fix by anchors and intent, not redirects: the LA page links to /video-ad-production/ and /commercial-video-production/ with those exact phrases, and its own copy stays about Los Angeles.

### 4.5 Competitors
Blocked: no SERP credits in OpenSEO or Semrush, and competitor sites are not reachable from this sandbox. Owner input needed: the top 5 results for the 10 buyer keywords, or keyword tool credits.

### 4.6 Plan

Keep and improve (daily loop, one main keyword each): /what-is-a-vsl/ (vsl, vsl cost), /video-ad-cost-calculator/, /video-ad-production/, /commercial-video-production/, /case-studies/, /case-studies/lead-generation/, /case-studies/ecommerce/, /ugc-ads-examples/, /video-ad-specs/, /video-marketing-agency/, /ctv-ads/, /video-production/los-angeles-ca/, /vsl-production/, /ugc-ad-agency/.

Merge: none proposed now.

Noindex (needs approval, more than 5 pages): option to noindex the case studies with no Search Console impressions in 3 months and keep the rest. 79 of 94 show no query-level impressions, but the page report shows many of them with 1 to 5 impressions, so the list must be checked page by page before any noindex. Recommendation: leave all 94 indexed for now and add a unique 2 to 3 sentence summary to the 10 with the most impressions.

410 or delete: none.

Redirect: none. (The 2 internal links that hit a 301 are fixed by editing the link, not by a redirect.)

Missing pages (need approval, 1 new page a day max): /vsl-cost/ with the published price table, linked from /what-is-a-vsl/ with the anchor "VSL cost". Alternative without a new URL: a price table section on /vsl-production/.

Technical fixes:
- T1 (non destructive, ready): /ad-creative-fatigue/ links to 2 case studies through a 301. Point the links at the final URLs (/case-study/apparel-brand-43970-in-one-day-4-36x-roas/ and /case-study/ecommerce-brand-133000-in-one-month/).
- T2 (non destructive, ready): shorten the 2 descriptions over 160 characters.
- T3 (non destructive, ready): width and height on the header logo.
- T4 (needs approval, theme and plugin area): defer jQuery and jquery-migrate, inline critical CSS, load Google font CSS without blocking. Test on a staging copy or page by page because Elementor widgets depend on jQuery.
- T5 (needs owner input): founder Person schema needs the founder's name and profile links. [[TODO: owner input: founder name, role and LinkedIn or other profile URL]]
- T6 (ready): H1 keyword fixes on /ctv-ads/, /video-production/, /testimonial-video-ads/, /case-studies/ecommerce/ as part of the daily CTR step, one page at a time.
- T7 (ready): 3 to 5 in-content links in to /vsl-production/, /video-marketing-agency/, /tiktok-video-ads/, /youtube-video-ads/, /ad-creative-agency/.
- T8 (ready): anchor fixes on the LA page for the cannibalised production queries.

Indexing (owner, Search Console, Request indexing, about 10 a day): /video-production/, /testimonial-video-ads/, /social-media-video-production/, /animated-video-production/, /commercial-video-production/, /ecommerce-video-ads/, /video-ad-production/, then the Discovered and Unknown lists below. The Google Indexing API is no longer used (prompt v2).

---

## Earlier plan (23 Dec to 1 Jan)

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
