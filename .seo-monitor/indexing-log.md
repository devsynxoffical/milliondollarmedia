# Google Indexing API log

Rule (owner, 2026-11-19): at most 20 URLs in any rolling 24 hours (every request counts, also rejected ones),
never resend a URL sent in the last 7 days. Read-only URL Inspection and IndexNow are not limited.

| Time (UTC) | URL | Response |
|---|---|---|
| 2026-11-16 | /what-is-a-vsl/ | 200 |
| 2026-11-19 07:31 | /ugc-ads-examples/ | 200 |
| 2026-11-19 07:31 | /what-is-a-vsl/ | 429 (daily quota) |
| 2026-11-19 07:31 | /portfolio/ | 429 (daily quota) |
| 2026-11-19 18:27 | /roofing-video-marketing-services/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /hvac-video-marketing-services/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /plumbing-video-production/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /home-service-business/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /mva/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /real-estate/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /solar/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /saas/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /strategic-video-marketing-for-coaches/ | 429 (quota exceeded) |
| 2026-11-19 18:27 | /agency-owners/ | 429 (quota exceeded) |

Note: on a 429 stop the batch at the first rejection; every request counts toward the 20.
| 2026-11-20 06:28 | /video-production-for-marketing-guide/ | 429 |
| 2026-11-20 07:03 | /video-ad-agency/ | 429 |
| 2026-11-20 18:35 | /roofing-video-ads/ | 429 |
| 2026-11-21 06:30 | (none sent) | skipped: every request since 2026-11-19 returned 429; waiting for the Google Cloud quota to be checked |
| 2026-11-21 18:30 | (none sent) | skipped: Indexing API quota still rejecting every request (429) |
| 2026-11-22 06:30 | (none sent) | skipped: Indexing API quota still rejecting every request (429) |
| 2026-11-22 18:30 | (none sent) | skipped: Indexing API quota still rejecting every request (429) |
| 2026-11-23 06:30 | (none sent) | skipped: Indexing API quota still rejecting every request (429) |

**2026-11-23: Google Indexing API no longer used.** The 23 Nov 2026 plan (CLAUDE_CODE_TOP10_milliondollarmedia_us.md) says not to use it. No further requests will be sent; IndexNow is used instead and the owner requests indexing in URL Inspection.
| 2026-11-23 07:45 | IndexNow: 10 URLs (UGC page, HVAC and VSL guides, 2 new guides, home, portfolio, mastermind, video ad agency, ecommerce video ads) | 200 |
| 2026-11-23 09:55 | IndexNow: 5 URLs after the content update (video ad agency, VSL, HVAC, real estate, UGC) | 200 |
| 2026-11-23 18:30 | (none sent) | no pages changed since the 09:55 IndexNow submission |
| 2026-11-24 06:40 | (none sent) | /our-story/ change not deployed yet; no live page changed |
| 2026-11-24 | IndexNow: /our-story/ (new link block) and / (Organization schema description) | 200 |
| 2026-11-24 18:30 | (none sent) | no pages changed this run |
| 2026-11-25 06:30 | (none sent) | no pages changed this run |
| 2026-11-25 | IndexNow (Bing): 3 new pages (commercial video production, video marketing agency, Los Angeles) + /hvac-video-marketing-los-angeles/ (new link) | 200 |
| 2026-11-25 18:30 | (none sent) | no pages changed this run |
| 2026-11-26 06:30 | (none sent) | no pages changed this run |
| 2026-11-26 | IndexNow (Bing): all 208 sitemap URLs after the metadata pass (case titles, H1s, descriptions, 6 new case slugs, hub answer blocks, page and post titles). Google: sitemap_index.xml and case-study-sitemap.xml resubmitted through the Search Console sitemaps API (204) | 200 |
| 2026-11-26 18:30 | (none sent) | no pages changed this run |
| 2026-11-27 06:30 | (none sent) | no pages changed this run |
| 2026-11-27 18:30 | (none sent) | no pages changed this run |
| 2026-11-28 06:30 | (none sent) | no pages changed this run |

- 2026-11-28 evening: IndexNow none sent (no site changes).

- 2026-11-29 morning: IndexNow none sent (no site changes).

- 2026-11-29: IndexNow (api.indexnow.org, 200) for 20 URLs: https://milliondollarmedia.us/video-ad-production/ https://milliondollarmedia.us/tv-commercial-vs-social-video-ads/ https://milliondollarmedia.us/blogs/ https://milliondollarmedia.us/llms.txt https://milliondollarmedia.us/ https://milliondollarmedia.us/video-ad-agency/ https://milliondollarmedia.us/ecommerce-video-ads/ https://milliondollarmedia.us/commercial-video-production/ https://milliondollarmedia.us/video-marketing-agency/ https://milliondollarmedia.us/video-production/los-angeles-ca/ https://milliondollarmedia.us/what-is-a-vsl/ https://milliondollarmedia.us/hvac-facebook-ads/ https://milliondollarmedia.us/hvac-video-marketing-services/ https://milliondollarmedia.us/plumbing-video-production/ https://milliondollarmedia.us/home-service-business/ https://milliondollarmedia.us/saas/ https://milliondollarmedia.us/strategic-video-marketing-for-coaches/ https://milliondollarmedia.us/agency-owners/ https://milliondollarmedia.us/solar/ https://milliondollarmedia.us/mva/. Search Console sitemaps resubmitted (sitemap_index, post, page: 204). No Indexing API.

- 2026-11-29 evening: IndexNow none sent (no changes since the 29 Nov afternoon submission).

- 2026-11-30 morning: IndexNow for /video-production/los-angeles-ca/, /commercial-video-production/, /video-ad-production/.

- 2026-11-30 07:0x: IndexNow (200) for /ugc-ads-examples/, /hvac-facebook-ads/, /how-much-do-video-ads-cost/, /product-video-ads/, /video-production/los-angeles-ca/, /best-video-production-agency-los-angeles/ (now 301).

- 2026-11-30 daily blog: IndexNow (200) for /video-ad-hooks/, /product-video-ads/, /blogs/, /llms.txt; sitemap_index resubmitted (204). URL Inspection: /video-ad-production/ and /tv-commercial-vs-social-video-ads/ "Submitted and indexed" (crawled 29 Nov, same day as published); /video-ad-hooks/ "URL is unknown to Google" (published today). No post from 3 days ago (27 Nov).

## 2026-12-08
- IndexNow (200 accepted): /international/, 5 country pages, 10 city pages, /bookcall/

## 2026-12-15
- IndexNow (200 accepted), 15 URLs: /video-ad-metrics/, /holiday-video-ads/, /how-long-should-a-video-ad-be/, /ad-creative-fatigue/, /how-to-test-video-ad-creatives/, /creative-strategy/, /creative-strategist/, /tv-commercial-vs-social-video-ads/, /product-video-ads/, /how-much-do-video-ads-cost/, /blogs/, /llms.txt and 3 case studies with corrected descriptions. All 5 new posts in post-sitemap.xml and llms.txt. No Indexing API.

## 2026-12-16
- IndexNow (200 accepted), 181 URLs: all case study pages and hubs, home, US location pages (new lead forms and footer links). No Indexing API.
- 2026-12-16: IndexNow 17 URLs (home, new case slug, old slug, commercial, portfolio, video-ad-agency, 11 guides): 200
- 2026-12-17: IndexNow 86 noindexed case URLs + /case-study-sitemap.xml: 200
- 2026-12-17: IndexNow case sitemap + renamed/retired case URLs + hubs: 200

| 2026-12-17 | IndexNow | 17 URLs: 5 international country pages, 10 merged city URLs (301), /international/, page sitemap | 200 |
| 2026-12-17 | IndexNow | 10 URLs: home, video ad production, CTV ads, commercial, video marketing agency, LA, UGC ad agency, ad creative agency, social media video production, our story | 200 |
| 2026-12-17 | IndexNow | /what-is-a-vsl/, /ctv-ads/, /video-ad-production/ (content upgrades) | 200 |
- 18 Dec 2026: IndexNow 10 URLs (3 new service pages + 6 linking pages + llms.txt): 200
- 18 Dec 2026: IndexNow 4 URLs (ctv-ads, video-ad-production, what-is-a-vsl, commercial-video-production): 200
- 18 Dec 2026: IndexNow 3 URLs (commercial-video-production, tiktok-video-ads, youtube-video-ads): 200
- 18 Dec 2026: IndexNow 1 URL (video-editing-services): 200
- 18 Dec 2026: IndexNow 7 URLs (video-marketing-agency + 6 linking pages): 200
- 18 Dec 2026: IndexNow full sitemap, 191 URLs (posts, pages, case studies, local): 200
- 18 Dec 2026: IndexNow 7 URLs (content-creation-agency + 6 linking pages): 200
- 20 Dec 2026: IndexNow 1 URL (sizzle-reel): 200
- 21 Dec 2026: IndexNow 1 URL (ad-creative-agency): 200
