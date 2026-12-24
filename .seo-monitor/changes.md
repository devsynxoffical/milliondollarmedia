# SEO change log (before / after record)

Every change has a reason, the affected URL, how it is validated and when it is re-checked.
Baseline data: Google Search Console, pulled 2026-11-19 (data to 2026-11-17). GA4 (G-PTHZQ0EL6Q) not readable yet: the Analytics API is disabled in the Google Cloud project and the service account has no GA4 access.

## Baseline (2026-11-19)

| Period | Clicks | Impressions | CTR | Avg position | Non-brand clicks |
|---|---|---|---|---|---|
| Last 28 days (Oct 21 – Nov 17) | 20 | 362 | 5.5% | 4.3 | 0 |
| Previous 28 days (Sep 23 – Oct 20) | 6 | 357 | 1.7% | 5.5 | 0 |
| Last 3 months (Aug 20 – Nov 17) | 61 | 2,139 | 2.9% | 5.9 | 0 |
| Previous 3 months (May 22 – Aug 19) | 63 | 1,303 | 4.8% | 9.1 | 0 |

Noise in these totals: 924 impressions in the last 3 months came from the unrelated query "technology milliondollarthings.com" (Aug 25-26, Sep 8-10) and 159 from "site:" checks. Without them the last 3 months have about 1,056 impressions, all brand searches.

Indexing (URL Inspection of all 200 sitemap URLs, 2026-11-19):
- Indexed: 9 of 28 pages and posts (home, blogs, book-your-call, our-story, 3 case-study hubs, 2 new Facebook-ads guides); 150 of 172 case-study pages.
- Crawled, not indexed: all 10 service pages, the VSL guide and 7 older blog posts (some since April).
- Discovered or unknown: portfolio, real-estate, 22 case-study pages.

Brand: Google's knowledge panel for "million dollar media" belongs to milliondollarmedia.com (Million Dollar Media LLC, Woodbridge, NJ, promotions / insured contests). milliondollarmedia.us is not in the top 14 results of a US read of that query.

Authority: 38 backlinks from 35 domains, spam score 59, rank 0 (OpenSEO, 2026-11-19).

## Changes

| # | Date | URL | Change | Reason | Validation | Re-check |
|---|---|---|---|---|---|---|
| 1 | 2026-11-19 | / | H1 moved from "WE MAKE CONTENT THAT" to the subline, which now reads "VIDEO ADS. CREATIVE. DIGITAL ADVERTISING. SOCIAL MEDIA."; the old H1 becomes an H2 with identical styling | The only page with organic clicks had an H1 with no description of the business and "video ads" appeared 0 times on the page | Rendered H1 text; before/after hero screenshots; Search Console queries for / that mention video ads | 2026-12-03 |
| 2 | 2026-11-19 | /portfolio/ | Added ~400 words: what the examples are, a list of all 15 industries with real video counts linking to the service pages, 4 FAQs with real prices and turnaround, FAQPage data | 65 real video ads but only 96 words of text; Google has not crawled it; matches "video ads examples" (320/mo, KD 0) and "facebook video ad examples" (390/mo, KD 10) | Rendered word count; URL Inspection moves from "Discovered" to crawled/indexed; impressions for "video ad examples" queries | 2026-12-03 |
| 3 | 2026-11-19 | 10 service pages | Removed the identical "Million Dollar Media" intro block (Elementor aab0427) | Same text on all 10 pages, and its "5,000 B2B brands served" claim contradicts "500+ brands" on /our-story/ | Unique-text share per page (sim.py) before vs after; URL Inspection status after recrawl | 2026-12-03 |
| 4 | 2026-11-19 | /, /portfolio/, posts, 10 service pages | 2-step lead form (industry + budget chips, then contact details). Leads are saved in WP admin > Leads and emailed to vaishali@milliondollarmedia.us; spam guard (honeypot, min fill time, 5/hour/IP); fires GA4 `generate_lead` and Meta `Lead` | The site had no on-page way to become a lead except leaving for the booking page | Test lead 2026-11-19: API 200, saved, email sent. Count of real leads in WP admin; GA4 generate_lead events once GA4 is readable | 2026-12-03 |
| 5 | 2026-11-19 | /ugc-ads-examples/ (new) | New page: 38 real UGC-style client ads with industry filter, hook per video, pattern breakdown, UGC vs polished table, process, lead form, FAQ + FAQPage data; linked from footer and /portfolio/ | People search for "ugc ad examples" and the videos already existed but were not described anywhere | Indexing API accepted 2026-11-19 (IndexNow 200). URL Inspection status; impressions for "ugc" queries | 2026-12-03 |
| 6 | 2026-11-19 | /what-is-a-vsl/ | Added a "Real VSL examples" box with 4 client VSLs; title now "What Is a VSL? Video Sales Letter Guide + Real VSL Examples" | Page is "crawled, not indexed": generic text, no examples; "vsl examples" searches want examples | URL Inspection moves to indexed; impressions for "vsl" queries | 2026-12-03 |
| 7 | 2026-11-19 | 10 service pages | Light theme; industry videos (home-page reel cards) moved right after the hero; removed the "As featured in" / "100X your productivity" block, the newsletter block and the testimonials grid. Roofing: also removed the problems, what-we-make and testimonial sections, and swapped the off-topic agency video for a roofing image | Owner request: dark pages looked bad and repeated the same blocks on every page | Visual check desktop + mobile (no horizontal overflow, 1 H1, 200); URL Inspection and impressions per page | 2026-12-03 |
| 8 | 2026-11-20 | /facebook-ads-for-roofers/, /roofing-video-marketing-services/ | Retargeted from "roofing facebook ads / roofing ads / roofing marketing" to "roofing video ads" and "roofing ad creatives" (title, H1, intro, meta, focus keyword, nav and footer labels) | Keyword plan 20 Nov: roofing leads/ads/marketing belong to roofingsystems.co; two sister sites competing for one keyword split the ranking | Search Console queries for roofing pages; no "roofing leads" overlap with roofingsystems.co | 2026-12-04 |
| 9 | 2026-11-20 | /, /hvac-facebook-ads/, /what-is-a-vsl/, /ugc-ads-examples/, /real-estate/ | Title, H1 / first paragraph and Rank Math focus keyword aligned to the mapped keyword: video marketing agency + video production agency; hvac facebook ads; video sales letter, vsl examples, what is a vsl; ugc ads examples, ugc examples; real estate video marketing | Keyword plan 20 Nov, step 2 (retitle existing pages) | Impressions per mapped keyword in Search Console; Semrush position tracking | 2026-12-04 |
| 10 | 2026-11-20 | /video-ad-agency/ (new), /ecommerce-video-ads/ (new) | Two P1 pages: "video ad agency" (390/mo, KD 12) and "ecommerce video ads" (210/mo, KD 5). Real portfolio videos, published case studies, live pricing with package options, lead form, FAQ + FAQPage data; linked from footer, Portfolio and each other | Keyword plan 20 Nov, step 3 (P1 new pages) | Indexing status (URL Inspection), impressions and position for the target keyword | 2026-12-04 |
| 11 | 2026-11-20 | /, /ecommerce-video-ads/, /roofing-video-marketing-services/, /what-is-a-vsl/, /real-estate-video-marketing/ (was /real-estate/), /roofing-video-ads/ (was /facebook-ads-for-roofers/) | Rule: the primary keyword sits in the title, meta description, H1 and slug. Home H1 now "VIDEO MARKETING AGENCY. VIDEO ADS. CREATIVE."; ecommerce page uses "Ecommerce"; roofing service page primary = roofing video marketing; VSL guide primary = what is a vsl; two slugs changed with 301 redirects (inc/redirects.php) and all internal links updated | Owner rule (20 Nov) | Audit script: 9/9 pages pass title, description, H1, slug; old URLs return 301; sitemaps list the new URLs | 2026-12-04 |
| 12 | 2026-11-20 | /facebook-ad-creatives-mastermind/ (new) | Creative Mastermind page, light theme: tagline H1, blank video placeholder, 6 lessons, creator cards and Trusted-by logos from the home page, testimonials, case-study categories, FAQ, lead form. Primary keyword "facebook ad creatives" in title, description, H1 and slug | Owner request (new page with supplied copy) | 200, one H1, indexable, in page sitemap, IndexNow 200; desktop + mobile screenshots, no sideways scroll | 2026-12-04 |
| 13 | 2026-11-23 | /ugc-ads-examples/ | Before: 38 videos with industry and hook only, 5 FAQs. After: every video has a hook type and a one-line breakdown of why the opener works; new section "UGC ad examples by hook type" (6 hook families with example hooks); FAQ "What makes a good UGC ad hook?" (6 FAQs, FAQPage data); links to /video-ad-agency/ and /ecommerce-video-ads/ | 23 Nov plan task 1: "ugc ads examples" at 27.3, "ugc ad examples" at 39.8. More embedded videos not added: Vimeo is not reachable from this machine, so new videos could not be checked | 200, 1 H1 with "UGC ads examples", canonical, FAQPage 6 questions, 38 breakdowns rendered, no sideways scroll | 2026-12-07 |
| 14 | 2026-11-23 | / and /portfolio/ | Before: /video-ad-agency/ and /ecommerce-video-ads/ linked only from the footer. After: "Video ad services" link block in the page content (video ad agency, ecommerce video ads, UGC ads examples, video sales letters, Creative Mastermind) | Task 2. Also gives /facebook-ad-creatives-mastermind/ its first internal link (was an orphan in the 23 Nov audit) | Block present on both pages, 200, 1 H1, canonical unchanged | 2026-12-07 |
| 15 | 2026-11-23 | /hvac-facebook-ads/, /what-is-a-vsl/ | Before: 4 FAQs each, no FAQ schema. After: 7 FAQs each. HVAC: "What are HVAC Facebook ads?", "Who should HVAC Facebook ads target?", "What should an HVAC lead form ask?". VSL: "What is a video sales letter?", "Where can I see video sales letter examples?", "How much does a video sales letter cost?". FAQPage data now built from each post's own FAQ section (all posts). Title, H1 and intro already held the target keywords, unchanged | Task 3: "hvac facebook ads", "video sales letter", "vsl examples". Answers use only facts already in each article | FAQPage 7 questions on both; 1 H1 with keyword; canonical | 2026-12-07 |
| 16 | 2026-11-23 | 4 old posts (2058, 1971, 1885, 1699) and page 1663 | Before: 8 "book a call" buttons linked to milliondollarfunnels.us/book-a-call. After: they link to /book-your-call/ on this site | Task 4: no sitewide sister-site footer links existed; these were the only sister-site links on the site | Live check: 0 sister-site links on all pages checked | 2026-12-07 |
| 17 | 2026-11-23 | /how-much-do-video-ads-cost/ (new), /product-video-ads/ (new) | Two articles. 1: "How Much Do Video Ads Cost?" (focus: video ads cost) with published prices and 4 published case results, links to /video-ad-agency/. 2: "Product Video Ads: 7 Formats That Sell" (focus: product video ads) with 3 published e-commerce results, links to /ecommerce-video-ads/. Each money page links back | Task 5. Keyword difficulty could not be checked (OpenSEO out of credits); both are long-tail questions not covered by any existing page | 200, 1 H1 with keyword, unique title and description, canonical, FAQPage 4 questions each, no em dashes | 2026-12-07 |
| 18 | 2026-11-23 | Site-wide footer | Before: tagline "Agency—" typed with an em dash. After: "Agency" with the same dash drawn in CSS | Task file rule: no em dashes in any text | Footer looks the same; no em dash characters in visible page text | 2026-12-07 |
| 19 | 2026-11-23 | .seo-monitor | Google Indexing API retired (task file rule); monitor now reports the 10 target keywords (position, impressions, ranking page, count in the top 10); new guides added to the priority pages | Weekly tracking for the 90-day goal | Next scheduled run 2026-11-23 18:23 UTC | 2026-11-23 |
| 20 | 2026-11-23 | /video-ad-agency/ | Content update (CLAUDE_CODE_CONTENT file). Title: "Video Ad Agency for Lead Gen and Ecommerce Brands" (was "Video Ad Agency for Done-for-You Video Ads..."); new description and H1; "What does a video marketing agency do?" paragraph under the intro; new intro for the videos section; 6 format cards rewritten (5 file items mapped onto the 6 existing cards: static and GIF split); results intro with the 4 published ecommerce results; in-house comparison intro; steps Brief, Scripts, Production, Delivery (+ existing Test & scale, 5 items kept); FAQ 5 -> 6 new questions; Service + FAQPage data. Note: page was edited on 20 Nov (changelog checked; no conflict). FAQ 2 uses the published prices instead of "a few hundred to several thousand dollars", which is not a site figure | Content file, primary keyword video ad agency | 200, 1 H1, title and description exact, FAQPage 6 matches visible text, no mobile overflow | 2026-12-07 |
| 21 | 2026-11-23 | /what-is-a-vsl/ | Title, description and H1 ("What Is a VSL? A Video Sales Letter Guide With Real Examples") updated. New copy in: What is a VSL in marketing, VSL vs. text page vs. video ad, script template, cost. Structure list: 6 of the 8 existing steps rewritten with the file copy (agitation and story kept; no items removed). The "How long" sub-section moved under "When a VSL is the right choice" as "How long should a video sales letter be?" with the new copy. FAQ 7 -> 6 new questions. Links to /video-ad-agency/, /ugc-ads-examples/, /how-much-do-video-ads-cost/. Note: edited 23 Nov (entry 15), changelog checked | Content file, primary keyword video sales letter | 200, 1 H1, FAQPage 6 matches visible text | 2026-12-07 |
| 22 | 2026-11-23 | /hvac-facebook-ads/ | Title, description and H1 updated. New copy in "Do Facebook ads work for HVAC companies" and the funnel intro (tables and real-data paragraphs kept). Setup steps: the 5 headings are the file's 5 steps, with the existing detail (season offers, geo targeting, qualifying questions, routing and tracking) placed under the matching step. HVAC ad ideas: 5 new items. FAQ 7 -> 5 new questions. Links to /hvac-video-marketing-services/, /video-ad-agency/, /how-much-do-video-ads-cost/. Note: edited 23 Nov (entry 15), changelog checked | Content file, primary keyword hvac facebook ads | 200, 1 H1, FAQPage 5 matches visible text | 2026-12-07 |
| 23 | 2026-11-23 | /real-estate-video-marketing/ | Title "Real Estate Video Marketing for Agents and Investors", new description, H1 "Real Estate Video Marketing for Agents, Investors and Brokerages". Section 1 copy replaced (published case-study paragraph kept); sections 2 to 5 (why video, video ideas, video ads, is videography worth it) added inside the existing results block. FAQ: the generic service questions replaced by the file's 5, FAQPage data from the same list | Content file, thin priority page | 200, 1 H1, FAQPage 5 (same data as the on-page chat FAQ), no mobile overflow | 2026-12-07 |
| 24 | 2026-11-23 | /ugc-ads-examples/ | Title, description, H1 "UGC Ads Examples That Real Brands Ran". "What is UGC in marketing?" paragraph; industry section intro; every example shows Hook, Format and Why it works; hook groups renamed to the file's hook types where the examples match (Problem, Curiosity, Result, plus Call-out, Objection and Presenter-led: 6 groups kept; no example uses an unboxing or comparison hook, so those are not shown); copy added to the pattern and UGC-vs-brand sections; FAQ 6 new questions. Note: edited 23 Nov (entry 13), changelog checked | Content file, primary keyword ugc ads examples | 200, 1 H1, FAQPage 6 matches visible text | 2026-12-07 |
| 25 | 2026-11-23 | All pages with a meta-map title | Rank Math's capitalize-titles option was changing "for/and" to "For/And"; mapped titles are now output exactly as written | Content file: titles exactly as written | Titles on the 5 pages match the file character for character | 2026-12-07 |

| 26 | 2026-11-24 | /our-story/ | Before: no in-content links to the new guides. After (code ready, commit 1f4928cb on the work branch): "Video ad services" link block at the end of the page with video ad agency, ecommerce video ads, UGC ads examples, video sales letters, Creative Mastermind, plus how much video ads cost, product video ads and roofing video ads | Four pages became indexed on 23 Nov (/roofing-video-ads/, /facebook-ad-creatives-mastermind/, /how-much-do-video-ads-cost/, /product-video-ads/); /our-story/ is indexed, gained impressions (4 to 29 per week) and was not edited in the last 7 days | Deployed 24 Nov after the owner request: block live with the 3 guide links, 1 H1, no mobile overflow | 2026-12-08 |
| 27 | 2026-11-24 | Site-wide (robots.txt, /llms.txt, Organization schema) | AEO/GEO plan week 1. robots.txt: before, AI crawlers only covered by the generic group; after, an explicit Allow group for GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot, Google-Extended, ClaudeBot and Claude-SearchBot (same private paths blocked). llms.txt: before, no video ad agency, ecommerce, UGC, VSL, cost guide or mastermind pages and only base prices; after, all of them listed plus every package price and the 4 published e-commerce results, with an Updated date. Organization schema: before, Rank Math's old slogan description ("10 years of ad mastery", conflicts with 12+ years on Our Story); after, the one brand sentence also used in llms.txt | AEO and GEO Keyword Report, 24 Nov 2026 | robots.txt, llms.txt and the MarketingAgency description checked live | 2026-12-24 (first monthly GEO prompt check) |
| 28 | 2026-11-25 | /commercial-video-production/ (new), /video-marketing-agency/ (new), /video-production/los-angeles-ca/ (new) | SEO plan 25 Nov, week 1 run (3 new pages, the per-run maximum). Same landing template as /video-ad-agency/ with page-specific copy, published prices and published case results only; FAQPage + Service + BreadcrumbList data; footer and llms.txt links. LA page built after the owner confirmed a real Los Angeles address (street address not on the page yet: LocalBusiness schema waits for it). Old LA HVAC post (2328) now links to the LA page | commercial video production 2,400/mo KD 15; video marketing agency 2,900/mo KD 31; video production company los angeles. Note: home still titled "Video Marketing Agency..." until its 7-day window clears (27 Nov) | 200, self canonical, 1 H1, titles 35/52/43 chars, descriptions 147/150/153, valid JSON-LD, 0 em dashes, 1,635 to 1,844 words, 49 to 57% unique vs each other (no sibling city pages yet), no mobile overflow, IndexNow 200 | 2026-12-09 |
| 29 | 2026-11-25 | Site-wide case study cards | Before: captions imported from social posts showed em dashes (e.g. "4.39 ROAS—this skincare brand"). After: shown as commas in every case study grid | Rule: no em dashes anywhere | 0 em dashes on the new pages | 2026-12-09 |
| 30 | 2026-11-26 | 171 case study pages | Metadata pass (owner request: titles, descriptions and slugs must be proper). Titles: before, 13 cut off with "..." and 3 over 60 characters; after, every title is number-led or headline-led, 60 characters or fewer, no "...", unique, output exactly (no automatic Title Case). Descriptions: before, 7 under 70 characters and many ending in "..."; after, 110 to 155 characters ending on a full sentence. H1: before, 53 were whole social post sentences of 120 to 190 characters; after, the first clear sentence (max 110) or the number-led title | Owner request; 7-day rule window for casepages.php was one day short (20 Nov), done on the owner's instruction | Full re-audit of 208 URLs: 0 titles over 60, 0 descriptions over 160, 0 cut-off titles, 0 duplicate titles, 1 H1 everywhere | 2026-12-10 |
| 31 | 2026-11-26 | 6 case study slugs + 1 duplicate | Only the case pages Google had not indexed got clear slugs, each with a 301 from the old slug: dtc-brand-61960-in-one-day-3-80-roas, dtc-brand-94500-in-21-days, dropshipping-store-491798-revenue, dropshipping-brand-1500-in-first-4-weeks, ecommerce-brand-156000-per-month, apparel-brand-74200-revenue-4-36x-roas. The 165 indexed case pages keep their URLs. Duplicate .../q4-is-shaping-up...-for-the-2/ now 301s to the original and is out of the sitemap | URL Inspection 26 Nov: 165 indexed, 7 not | All 7 old URLs return 301 to a 200 page | 2026-12-10 |
| 32 | 2026-11-26 | Home, mastermind, 5 service/guide pages, 6 old blog posts | Home title "Video Marketing Agency for Ads & Video Production | Million Dollar Media" (72) -> "Video Ad Agency for Brands and Local Businesses" (47), H1 "VIDEO MARKETING AGENCY. VIDEO ADS. CREATIVE." -> "VIDEO AD AGENCY FOR BRANDS." (plan: home targets video ad agency, /video-marketing-agency/ owns video marketing agency). Mastermind title 64 -> 43. Descriptions trimmed under 155 on home, agency owners, plumbing, mastermind, cost guide, roofing services, roofing video ads. 6 old posts: punctuated H1s (slugs kept) and exact SEO titles/descriptions. Mobile home hero: H1 was covered by the creator cards, now clear | Plan 25 Nov + owner request | Re-audit clean; home H1 checked on iPhone 13 | 2026-12-10 |
| 33 | 2026-11-26 | Site-wide | No em dashes in displayed text: 78 pages had them (case captions, old posts, page builder text); now replaced at display time in content, titles, descriptions and social tags (stored text and URLs unchanged) | House style rule | Re-audit: 0 pages with em dashes | 2026-12-10 |
| 34 | 2026-11-26 | /case-studies/, /case-studies/lead-generation/, /case-studies/ecommerce/ | AEO block: question H2, "In short" answer, key facts (live counts by industry, updated date), published example results, links to the money pages, 4 FAQs with FAQPage data | AEO/GEO plan: answer blocks on indexed pages with impressions (hubs at positions 6 to 9) | FAQ schema matches visible text on all 3; sitemaps resubmitted (Google API 204), IndexNow 208 URLs (200) | 2026-12-10 |
| 35 | 2026-11-26 | Funnel + tracking (mu-plugins/mdm-funnel-and-tracking.php 2.0) | Before: Meta pixel loaded twice (engine + Pixel Cat), Pixel Cat events duplicated the engine events with different IDs, CAPI ran with a saved test code, page event IDs were shared by everyone in the same hour, the thank-you redirect only covered 4 Video Ads products, the thank-you Purchase read the wrong URL parameters (fired $34.97 on every visit), Mastermind and Lead Pilot purchases fired no Purchase, Schedule fired on every visit to the booking page. After: one pixel; every event sent from the browser and the server (CAPI) with the same event_id; cache-safe IDs on cached pages; all Video Ads products route to /thank-you/, Mastermind to /theleadpilot/, Lead Pilot to /book-your-call/; Purchase once per order with the real value, plus VideoAdsPurchase / MastermindPurchase / LeadPilotPurchase; OpenAI pixel events contents_viewed, items_added, checkout_started, order_created, registration_completed, appointment_scheduled; no test code; prefill cookie HttpOnly. Pixel Cat Facebook pixel, CAPI and its Facebook event rules paused (backup option mdm_backup_fca_pc, undo with POST /mdm/v1/pixelcat-pause {"undo":1}); GA4 untouched | Owner funnel spec (26 Nov) | Live browser check: 1 pixel per page, one event set per page, server beacons 200; CAPI test accepted by Meta (events_received 1) | First real order |
| 36 | 2026-11-27 | /thank-you/, /portfolio/, case study category cards | OpenAI pixel: order_created now fires on every Thank You page load (before: only with a valid paid order in the URL, so a direct load showed nothing in the Pixel Helper); still once per paid order when the order is in the URL; Meta Purchase stays tied to a paid order. Added custom events: portfolio (page view), lead-gen-case-studies and ecom-case-studies (card clicks, matched by link target, 250 ms before navigation) | Owner request 27 Nov | Real browser test: order_created on /thank-you/, portfolio on /portfolio/, both card events sent before the page changed | Next real order |
| 37 | 2026-11-27 | /theleadpilot/, /book-your-call/, checkout | OpenAI custom events lead-pilot (Lead Pilot page) and premium-bookers (Book Your Call page) added. Found and removed duplicate Meta AddToCart + InitiateCheckout on checkout from Pixel Cat's WooCommerce integration (no event IDs, value as text); its GA4 WooCommerce setting is untouched, backup in mdm_backup_fca_pc | Owner request + full funnel check | Real browser check of all 8 steps: one Meta event and one OpenAI event per step | Next real order |
## Immediate validation (2026-11-19, live site)

1. `/`: rendered H1 is now "VIDEO ADS. CREATIVE. DIGITAL ADVERTISING. SOCIAL MEDIA." (was "WE MAKE CONTENT THAT"). Heading sizes measured at 1440 / 1024 / 768 / 390 px match the before state exactly (36/30 px desktop, 27.36/22.8 px tablet and phone). Search impact: re-check 2026-12-03.
2. `/portfolio/`: main-area text 96 → 408 words, one H1, FAQPage data present, all 15 industries listed with live video counts (63 unique videos). Indexing: still "Discovered" on 2026-11-19; re-check 2026-12-03.
3. Service pages, unique-text share before → after: roofing 59→61%, HVAC 58→62%, plumbing 64→64% (block was not on this page), home services 32→34%, MVA 63→66%, real estate 64→67%, solar 51→55%, SaaS 54→58%, agencies 65→69%, coaches 77→74% (block held unique text there). Indexing: all "Crawled - currently not indexed" on 2026-11-19; re-check 2026-12-03.

## Planned (from monitor runs)

- 2026-11-25: "hvac facebook ads cost" at position 18.2 (5 impressions) for /hvac-facebook-ads/. On or after 2026-11-30 (7-day rule), make the FAQ "How much do HVAC leads cost on Facebook?" answer it directly with the cost per lead range already published in the article table, and consider "HVAC Facebook ads cost" wording in the cost section heading. Do this with the scheduled 30 Nov AEO page items.
- 2026-11-28: /commercial-video-production/ (55 impressions/week, "commercial video production" 37 impressions at 38.5) and /how-much-do-video-ads-cost/ (14 impressions at 10.0) are gaining. Once the 7-day windows clear (home, portfolio, our-story after 2-3 Dec), add both to the "Video ad services" link block (inc/industry.php mdm_services_links_html) and link the cost guide from /video-ad-agency/ pricing area.

- 2026-11-29 morning: data supports the 30 Nov VSL price table ("vsl price" pos 14.0, 5 impr; "vsl" pos 19.9, 9 impr). "commercial video production" now 116 impr at pos 41.6: review title, H2s and internal links on 2 Dec when the page clears the 7-day window.

## 29 Nov 2026: owner request "leave 7 days rule, daily blog + indexing, enhance landing pages, SEO AEO GEO, performance"

- **7-day rule dropped** by the owner. The 12-hour monitor prompt was updated to match.
- **Landing pages:** `/video-ad-agency/`, `/ecommerce-video-ads/`, `/commercial-video-production/`, `/video-marketing-agency/` and `/video-production/los-angeles-ca/`.
  - Before: hero, cards, body, FAQ. No direct-answer box and no price table.
  - After: a "Quick answer" box under the hero with the question H2, an "In short" answer, key facts, the published price table and "Updated: November 2026".
  - OfferCatalog schema with the 7 published prices.
  - New in-depth sections:
    - video ad agency: how we judge ads, results by industry, who it fits;
    - ecommerce: formats, results by category, testing, specs;
    - commercial: types, TV vs. digital, process and timeline, cost drivers;
    - video marketing agency: first 30 days, channels;
    - LA: industries.
  - 1 or 2 new FAQs per page. All numbers come from published case studies.
- **Industry pages** ("crawled, not indexed"): HVAC services, plumbing, home service, SaaS, coaches, agency owners, solar.
  - Before: 2 paragraphs plus cases.
  - After: 3 to 4 new text sections each: a direct answer, video ideas, how we produce, prices.
- **Titles:**

| Page | Before | After |
|---|---|---|
| Commercial video production | "Commercial Video Production Company" | "Commercial Video Production: Prices, Process & Examples" (new description) |
| Video ad agency | "Video Ad Agency for Lead Gen and Ecommerce Brands" | "Video Ad Agency: Ads That Get Leads and Sales" |
| Solar | "Solar Ads & Video Marketing for Solar Companies" | "Solar Video Ads & Video Marketing for Solar Installers" |
| MVA | "MVA Leads & Personal Injury Lawyer Marketing With Video" | "MVA Video Ads for Personal Injury Law Firms" (owner approved the video angle) |

- **`/what-is-a-vsl/`** (post 4958):
  - "In short" definition at the top;
  - H2 "How much does a VSL cost?" renamed "VSL price: how much does a VSL cost?";
  - new "What decides the price of a VSL" table and a quick answer;
  - FAQ cost answer rewritten.
  - Data: "vsl price" pos 14.0, "vsl" pos 19.9.
- **`/hvac-facebook-ads/`** (post 4963):
  - new H2 "How much do HVAC Facebook ads cost?" with a quick answer from the published campaign numbers;
  - FAQ cost answer now gives the ranges.
  - Data: "hvac facebook ads cost" pos 18.2.
- **New posts:**
  - 5015 `/video-ad-production/`: 1,137 words, from GSC "video ad production" at pos 31.7;
  - 5016 `/tv-commercial-vs-social-video-ads/`: 825 words, from GSC "tv commercial video production" family.
  - Both linked from the commercial and video ad agency pages.
- **Daily blog:**
  - `.seo-monitor/blog-calendar.md` holds 30 topics and the rules;
  - scheduled task `trig_01Hu2z1oGd28vJwZo8tnEoAr` runs daily at 10:13 UTC;
  - posts carry their own SEO title and description in meta fields `mdm_seo_title` and `mdm_seo_desc`, registered in `seo.php`.
- **GEO, llms.txt:**
  - new "Quick answers" section;
  - 2 more case results;
  - guides list grows with every post (up to 200), each with its excerpt.
- **Speed (Lighthouse mobile):**
  - brand logo carousel now loads 300px logos lazily instead of 768px eagerly (20 images);
  - Astra's flexibility.js (an Internet Explorer polyfill) is removed;
  - home LCP went from 12.6 s to 8.0 s, but the score stayed at 54;
  - commercial page: 66 before, 65 after (same within test noise).
  - Remaining blockers: render-blocking CSS and jQuery, and font CSS files.
- **Scheduled items 30 Nov and 2 Dec:** the VSL, HVAC, video ad agency title and solar/MVA retitle parts are done now. Those runs should skip them.

## 30 Nov 2026 (morning monitor, GSC 22 to 28 Nov)

- **`/video-production/los-angeles-ca/`:**
  - Before: section "Video production for LA industries".
  - After: a new "Business video production in Los Angeles" section (H2) with a paragraph, and the industry list moved under it as an H3.
  - Data: "business video production los angeles" 5 impressions at position 58 (new query).
- **`/commercial-video-production/`:**
  - "Types of commercial videos" now opens with a sentence that names "advertising video production".
  - Data: "advertising video production" 4 impressions at position 66.
- **`/video-ad-production/` (post 5015):** added a link to `/product-video-ads/`, which has 20 impressions at position 19.4 and needs internal links.

## 30 Nov 2026: scheduled AEO items (trig_01Q6djWzBENzGwRtw4inqzVU)

- **`/what-is-a-vsl/`:** the "In short" definition, Updated date and price table were already done on 29 Nov.
  - The link to milliondollarfunnels.us/services/vsl-funnels is not added. That host can't be reached from this environment, so the URL could not be checked. Waiting for the owner to confirm it.
- **`/hvac-facebook-ads/`** (post 4963), video-angle retitle (owner approved):

| Field | Before | After |
|---|---|---|
| SEO title | "HVAC Facebook Ads: How to Get HVAC Leads (Real Data)" | "HVAC Video Ads: Facebook Ads That Get HVAC Leads" |
| H1 | "HVAC Facebook Ads: How to Get HVAC Leads With Real Data" | "HVAC Video Ads: Facebook Ads That Get HVAC Leads (Real Funnel Numbers)" |
| Intro | "With HVAC Facebook ads" | "With HVAC video ads on Facebook and Instagram" |

  - The description is new. The URL is unchanged. The cost FAQ was already answered on 29 Nov.
- **`/ugc-ads-examples/`:** added an "In short" answer and "Updated: November 2026" under the hero.
  - The link to sevenfigurestudio.us is not added. The host can't be reached from here; asking the owner if the site is live.
- **`/how-much-do-video-ads-cost/` (4998) and `/product-video-ads/` (4999):** "Updated November 2026" added to the short answer. Product post: the published prices were added to the short answer.
- **`/best-video-production-agency-los-angeles/`** (post 1885), merged into `/video-production/los-angeles-ca/`:
  - 301 redirect added in `inc/redirects.php`;
  - post set to draft, so it drops out of the sitemap (backup in scratchpad);
  - the LA page gets the guide's core advice as a new section, "How to choose a video production company in Los Angeles" (goal, relevant work, itemized quotes, FilmLA permits, union vs. non-union talent, usage rights, references).
- **LA street address:** not received yet, so no address or LocalBusiness schema was added. Asking the owner again.
- **Checks:** 200, 1 H1, title 60 characters or fewer, description 155 or fewer, FAQPage schema, no mobile overflow on all changed pages. The old URL returns a 301 to the LA page.

## 30 Nov 2026: daily blog

- **New post 5021, `/video-ad-hooks/`:** "Video Ad Hooks: 20 Examples From Real Campaigns", 1,274 words.
  - The 20 hooks come from real client ads in `data/ugc.json`, as shown on `/ugc-ads-examples/`.
  - Results cited: HVAC 326 leads at $5.57 with a 1.86% CTR; skincare $115,416 from $26,271.
  - FAQ with 5 questions.
- **`/product-video-ads/` (4999):** the "Test hooks first" bullet now links to `/video-ad-hooks/`.

## 30 Nov 2026: full SEO, AEO and GEO run (DEVSYNX brief)

7-day rule applied. Only `/real-estate-video-marketing/` (last changed 23 Nov) and `/blogs/` were outside the window, so those are the only existing pages upgraded. Template-level fixes and new pages are not limited by the rule.

**Technical (site-wide):**
- **Dashes:** 511 en dashes on 208 pages before, 0 after. A final-HTML filter turns ranges like "24–48" into "24 to 48" and other dashes into commas, in visible text, meta tags and JSON-LD.
- **Alt text:** template images without alt text before, 0 after. Alt now comes from the file name.
- **Descriptions over 155 characters:** 4 before (home-service-business 157, mva 156, portfolio 157, one skincare case 158), 0 after. The case description builder can no longer go past 155 or leave ",.".
- **Case study links:**
  - Before: related cases were always the first 4 in a niche, and 95 pages had fewer than 3 links in.
  - After: the next 4 indexable cases in the same niche, wrapping, plus a fill from other niches at a case-specific offset.
  - Niche service links now include med spa, skincare, supplement and ecommerce.
- **Author on blog posts:** 5 posts (4998, 4999, 5015, 5016, 5021) were credited to user 4, a name from the other client family. They now use DEVSYNX (9), the same as the other posts. Calendar and daily task updated.
- **REST users endpoint:** closed to visitors. Not verifiable from here, because the proxy is always logged in.

**New pages** (landing template, Quick answer box, OfferCatalog, Service schema, FAQPage, breadcrumbs):

| Page ID | URL |
|---|---|
| 5025 | `/med-spa-video-ads/` |
| 5026 | `/skincare-video-ads/` |
| 5027 | `/supplement-video-ads/` |
| 5028 | `/ai-video-ads/` |
| 5029 | `/ugc-ad-agency/` |
| 5030 | `/video-ad-agency-vs-freelancer/` |
| 5031 | `/video-ad-cost-calculator/` (working JS calculator, WebApplication schema) |

**Upgrades:**
- **`/real-estate-video-marketing/`:**
  - Before: hero lead "Video ads and funnels that bring buyers...", 4 sections, 5 short FAQs.
  - After: a 45-word direct answer under the H1 with an Updated date, 4 new sections (how it works, cost, results with 3 case links, videographer comparison) and 7 FAQs of 40 to 80 words.
- **`/blogs/`:**
  - H1: "Video marketing insights & growth strategies" became "Video Marketing Blog: guides to video ads, UGC and VSLs".
  - Lead: now a direct answer plus an Updated date.
  - Title and description now name "video marketing blog", and the roofing wording was removed.
  - New "Guides by topic" section and 5 FAQs with FAQPage schema.

**Links:**
- **Services block** (home, portfolio, our story): 8 new entries.
- **Landing page industries grid:** 3 new industry pages.
- **New pages:** a "Related" row on each.
- **Blog hub:** topic links.

**GEO:**
- llms.txt: 8 new lines.
- New `/llms-full.txt`: clean text of 42 pages, rebuilt daily, about 600 KB.

**Checks after deploy (full crawl of 218 URLs):** all 200, no titles over 60 or descriptions over 155, no duplicates, 1 H1 everywhere, self canonicals, OG tags everywhere, 0 JSON-LD errors, 0 en or em dashes, 0 images without alt. New pages have no mobile or desktop overflow and the calculator was tested in a browser.

**Robots:** spoofed Bingbot requests get 403 and spoofed GPTBot requests get 429 from the Hostinger server layer, not WordPress. Googlebot, OAI-SearchBot, ChatGPT-User, ClaudeBot, PerplexityBot and Google-Extended get 200 with full content. Real Bingbot and GPTBot access must be checked in Bing Webmaster Tools and Hostinger hPanel (owner).

**Submitted:** 21 URLs to IndexNow (200). Sitemaps resubmitted in Search Console (sitemap_index, page, post, case-study: 204).

## 2 Dec 2026: High Volume Keyword Plan (Semrush, US), stages 2 to 4

**Built (11 new URLs):**

| ID | URL | Main keyword |
|---|---|---|
| 5036 | `/content-creation-agency/` | content creation agency |
| 5037 | `/video-editing-services/` | video editing services |
| 5038 | `/sizzle-reel/` | sizzle reel |
| 5039 | `/ad-creative-agency/` | creative agencies |
| 5040 | `/animated-video-production/` | animated video production |
| 5041 | `/social-media-video-production/` | social media video production |
| 5042 | `/testimonial-video-ads/` | testimonial ads |
| 5043 | `/ctv-ads/` | ctv ads |
| 5033 | `/shot-list-template/` (post) | shot list template |
| 5034 | `/creative-strategist/` (post) | creative strategist |
| 5035 | `/creative-strategy/` (post) | creative strategy |

- **Secondary keywords** are H2s on the matching pages: content creation services, content production, motion graphics services, 2d animation services, short form video.
- **Links:**
  - The services block (home, portfolio, our story) has 8 new entries.
  - The blog hub has 2 new topic groups.
  - llms.txt has 8 new lines; llms-full.txt now has 50 pages.
- **Checks:**
  - All 11 URLs: 200, 1 H1, titles 60 or fewer, descriptions 155 or fewer, FAQ schema matches the visible text, Service schema on the 8 service pages, breadcrumbs, 0 dashes, no mobile or desktop overflow, 0 JS errors.
  - Full crawl of 228 URLs is clean. Links in to new pages: 5 to 18 each.
- **Submitted:** IndexNow for 17 URLs (200).
- **Not done:** sitemap resubmission and URL Inspection in Search Console. The service account key was lost when the session storage reset.

**Waiting:**
- **7-day rule:**
  - `/what-is-a-vsl/` and `/video-marketing-agency/`: from 6 Dec.
  - `/commercial-video-production/` (TV commercial sections), `/ugc-ad-agency/` (retarget to "ugc videos") and `/video-ad-hooks/` (retarget to "hook ideas"): from 7 Dec.
- **Owner decisions:**
  - `/corporate-video-production/` and `/event-video-production/` need on-site filming (decision 2).
  - Tier C competitor pages need approval (decision 5).
  - `/best-ugc-platforms/` needs competitor facts from their official sites, which this session cannot reach (network allowlist).

## 4 Dec 2026: agent readiness

1. **WebMCP:**
   - Read-only tools register on page load: get_video_ad_pricing, list_services, estimate_video_ad_cost, get_contact_info, find_case_studies.
   - The lead form is annotated with toolname "request_free_video_ad_plan" and a tool description.
2. **Markdown:**
   - `Accept: text/markdown` or `?format=markdown` returns a Markdown version of any page (noindex, `Vary: Accept`).
   - It is answered before the page cache starts, from an internal HTML fetch.
   - An earlier version let the cache store Markdown for about 50 minutes during slow deploys. The cache was cleared after each test, and normal visits were HTML again after every clear.
   - Fixed and verified on 4 pages, twice.
3. **Link headers (RFC 8288):** on every page (cache hits and misses), pointing to llms.txt, llms-full.txt and the page's Markdown alternate.
4. **About and contact:**
   - New `/contact/` page with ContactPage schema.
   - Footer now has "About Us" (`/our-story/`) and "Contact" (`/contact/`).
   - Legal pages (privacy policy and refund policy, both drafts; no terms page yet) are waiting for the owner.
5. **robots.txt:** "Content-Signal: search=yes, ai-input=yes, ai-train=no" added to every user-agent group.
6. **Homepage H1:** already present ("VIDEO AD AGENCY FOR BRANDS."), not hidden. Verified with browser, curl and bot user agents.
7. **Business schema:** telephone and address were already present. Added email and contactPoint.

**Also:** a page cache guard (only full HTML documents are cached) and an admin-only cache-clear endpoint.

## 6 Dec 2026: official social profiles

**Profiles added:**
- Facebook page: https://www.facebook.com/profile.php?id=61583427835259
- LinkedIn company page: https://www.linkedin.com/company/milliondollarmedia
- Instagram: https://www.instagram.com/milliondollarmediaofficial/
- YouTube: https://www.youtube.com/@milliondollarmediaofficial
- Facebook community: https://www.facebook.com/groups/milliondollarmedia

**Where:**
- **Business schema `sameAs`:** before, 3 profiles (old Facebook people URL, YouTube, Instagram); after, all 5.
- **Footer and menu social links:**
  - before: Instagram, plus Vaishali's personal Facebook and personal LinkedIn;
  - after: Instagram, Facebook page, LinkedIn company page, YouTube and the Facebook group.
- **Elementor social icon widget:** its personal Facebook and LinkedIn links are now rewritten to the company pages on output.
- **Contact page:** new "Follow us" line.
- **llms.txt:** new "Official profiles" line.

**Verified:** 5 pages, all 200, every page links the 5 company profiles, 0 personal profile links left.

## 6 Dec 2026: full audit with the claude-seo toolkit (v2.7.1)

**Toolkit runs:** crawl of 250 pages, transport and security headers, agent readiness, page checks and content quality on 10 key pages.
**Health score:** 85.1 / 100.

**Fixed and deployed:**
- WebMCP now detects document.modelContext as well as navigator.modelContext.
- Footer form annotated as "start_strategy_call_booking".
- FAQ chat form annotated as "ask_faq_question", with a named input.
- llms.txt:
  - key facts and quick answers moved into the intro (were H2 sections without links);
  - duplicate guide links removed.

**Result:** agent readiness passes every P0 to P3 check; all 3 forms annotated.

**Open, needs the owner:**
- Security headers: HSTS, nosniff, Referrer-Policy, frame protection.
- Mobile performance: Lighthouse 54 on the homepage.
- Width and height on template images.

## 2026-12-07 /bookcall redesign
- /bookcall (4939) rebuilt in Elementor: booking section, creators heading, clients carousel, Trusted By, services bar, creatives heading plus video grid ([mdm_reels_showcase]), case study category cards ([mdm_impact_cards]), then the sitewide live-calls section and footer.
- Removed the stray homepage "#pricing" button section from /bookcall; clients carousel placed in normal flow (CSS scoped to page-id-4939).
- "I have booked my call" button and booking listener send visitors to /bookingconfirmed/ (5045, noindex).

## 2026-12-08 International expansion (owner request after Zoom call; USA stays primary)
- New module inc/landing-intl.php: hub /international/ (5046), country pages under /video-ad-agency/: uk 5047, australia 5050, canada 5053, germany 5056, uae 5059; city pages: london 5048, manchester 5049, sydney 5051, melbourne 5052, toronto 5054, vancouver 5055, berlin 5057, munich 5058, dubai 5060, abu-dhabi 5061.
- Unique market content per page (ad rules, shopping calendar, regions, time zones, platforms). Proof only from published case studies (UK skincare, German med spa, Canadian car dealership, Canadian med spa via DWY program). No local offices claimed; prices in USD.
- Meta titles/descriptions via mdm_seo_meta_map filter; Service schema with areaServed; llms.txt and llms-full.txt entries; footer link "International (UK, AU, CA, DE, UAE)".
- Report: reports/MillionDollarMedia_International_SEO_Report_08-Dec-2026.pdf

## 2026-12-09 SEO fix plan (Million_Dollar_Media_SEO_Fix_Plan_09-Dec-2026.pdf)
- Case studies (246 pages, 171 indexable): new original summary per page (facts box, The challenge, What we did, The result, What other businesses can take from it), number-led H1s, unique titles (max 59 chars) and descriptions (115 to 158 chars); schema, breadcrumb and related cards use the new titles. Case pages without numbers get whole-phrase titles. Slugs unchanged.
- /commercial-video-production/: "Commercial video projects we produced" with 8 real client projects (Chiro, Electrician, Events, HVAC, Roofing, SaaS, Windows and Doors, Finance); longer FAQ answers.
- /video-ad-production/ (post 5015): 8 real ad examples, new section on ad production terms, new FAQ "What does an ad production company do?", longer answers, updated December 2026.
- /what-is-a-vsl/ (post 4958): new title "What Is a VSL? Meaning, Examples and VSL Price", VSL price list from our real prices, corrected the 2,064 result attribution (Canadian med spa via agency program), new FAQs, updated December 2026.
- Home page: "Popular" links to commercial video production, ad production, what is a VSL, UGC ads examples and video ad cost.
- IndexNow: 5 main pages plus 171 case pages (200).
- Backups: .seo-monitor/backups/post-4958-2026-12-09.html, post-5015-2026-12-09.html

## 2026-12-11 US location pages, blog posts and site check (owner: detailed week of work; USA is the primary market)
- New module inc/landing-us.php + data/us-cities.json. Hub /video-production/ (5004, published; was an empty draft parent, the URL used to 301 to a blog post).
- State pages: texas 5068, florida 5069, california 5070, new-jersey 5071.
- City pages (parent 5004): new-york-ny 5072, chicago-il 5073, houston-tx 5074, dallas-tx 5075, austin-tx 5076, san-antonio-tx 5077, miami-fl 5078, tampa-fl 5079, orlando-fl 5080, atlanta-ga 5081, phoenix-az 5082, san-diego-ca 5083, san-francisco-ca 5084, denver-co 5085, seattle-wa 5086, las-vegas-nv 5087.
- Each city page: unique market text, 4 local industries with 4 real client ads from ugc.json, areas targeted, time zone, 6 unique FAQs, unique title and description (716 to 773 words of city copy). Proof only from published case studies placed in that state by their captions (TX mortgage, solar, real estate; FL HVAC; NY med spa and remodeling; NJ HVAC; NYC/LA med spa). No offices claimed outside Los Angeles; no invented city or client numbers.
- Service schema with areaServed (City/State/Country), FAQPage, related links between state, city and nearby pages; Los Angeles page now links to the California pages and hub; llms.txt and llms-full.txt updated.
- Blog: /how-to-write-a-video-ad-script/ (5064), /video-ad-specs/ (5065), /ugc-ads-vs-studio-ads/ (5066); /video-ad-hooks/ (5021) links to the script guide (backup post-5021-2026-12-11.html).
- Fixes: 3 case study links corrected (live slugs differ), 3 international titles over 60 characters shortened (bug fix).
- Site check: 270 sitemap URLs all 200, 0 duplicate titles or descriptions, 95 links on new pages all 200.
- IndexNow: 28 URLs (200).

## 2026-12-15 Blog guides, internal links and site check
- Blog (calendar rows 7 to 11, category 25, author 9): /video-ad-metrics/ (5090), /holiday-video-ads/ (5091), /how-long-should-a-video-ad-be/ (5092), /ad-creative-fatigue/ (5093), /how-to-test-video-ad-creatives/ (5094). 1,325 to 1,489 words each, In short answer, question H2s, table, numbered list, 5 FAQs (FAQPage), real case study links only, published prices only.
- One link from the most related older post to each new guide (inserted before the FAQ): creative-strategy (5035) to ad-creative-fatigue; creative-strategist (5034) to how-to-test-video-ad-creatives; tv-commercial-vs-social-video-ads (5016) to how-long-should-a-video-ad-be; product-video-ads (4999) to holiday-video-ads; how-much-do-video-ads-cost (4998) to video-ad-metrics. Backups: backups/post-<id>-2026-12-15.html.
- Fix: case study meta descriptions capped at 155 characters (casepages.php mdm_case_seo_desc); 3 pages were 156 to 158.
- Site check: 269 sitemap URLs all 200, 1 H1 each, 0 duplicate titles or descriptions, 0 noindex, 0 invalid JSON-LD, 0 images without alt. All 25 link targets in the new guides return 200.
- IndexNow: 15 URLs (200).

## 2026-12-16 Lead capture, mobile speed and location links
- Lead form (2-step free plan form, source case-study-<cat>) added after the story section on all 246 case study pages (casepages.php) and on the 3 case study hubs (leads.php, source case-hub). Tested on iPhone 13 emulation: API 200, thank-you shown (honeypot filled, no lead saved).
- Home header video: re-encoded 9.3 MB 720p to 4.6 MB 960px (media 5100) and switched off on phones, which now show the existing background image (perf.php mdm_perf_header_video). Lab mobile FCP 9.1 to 7.3 s, LCP 11.3 to 9.3 s.
- Case study proof videos: preload none (was metadata). Case page mobile weight 4.2 MB to 0.56 MB.
- Footer: "Video production in" row linking all 17 US city pages, 4 state pages, /video-production/ and /international/ (footer.php, mdm-sections.css).
- Plan: reports/MillionDollarMedia_SEO_Plan_for_Leads_Dec-2026.pdf
- Floating contact buttons on every page (convert.php): Email (vaishali@milliondollarmedia.us), Call (+91 82877 82334) and WhatsApp, always visible bottom right; the Book a free call pill still appears after the first screen. Checked live on iPhone 13 and desktop.
- Bug fix: /portfolio/ was wider than the screen (1801px on 1440 desktop, 490px on 390 phone) because the tilted marquee band is 150% wide and was not clipped. Clipped in mdm-sections.css; page width now equals screen width on desktop and phone.

## 2026-12-16 Full SEO audit and fixes (owner: "fix all")
- Audit: 275 sitemap URLs crawled as Googlebot, Search Console 28 days and 3 months, URL Inspection on 20 key URLs, lab mobile speed and CLS sources, duplication, internal links, schema, images. Report: reports/MillionDollarMedia_SEO_Audit_Dec-2026.pdf, tracker reports/MillionDollarMedia_SEO_Audit_Issues_Dec-2026.csv.
- Home title: "Million Dollar Media: Video Ads, UGC Ads and VSLs" (was the same "Video Ad Agency" target as /video-ad-agency/; seo.php).
- 12 WooCommerce product pages: noindex (thin, no description, not in the sitemap; seo.php).
- Schema: Person "DEVSYNX" removed, Organization is author on pages and posts (geo.php). Visible byline and publisher box now say Million Dollar Media Team (blog.php, geo.php). Breadcrumbs start at Home (geo.php).
- Case slug with another company's name 301 to /case-study/dtc-brand-40000-in-sales-4-2x-roas/ (casepages.php).
- Speed: duplicate Syncopate and Poppins stylesheet skipped (mdm-sections.php); WooCommerce blocks and PayPal CSS removed from non-shop pages (perf.php, head and footer); hero fonts preloaded in head (perf.php).
- CLS (lab, Pixel 7): /video-ad-agency/ 0.184 to 0.000 (font preload); home 0.136 to 0.007 (hero phone height set in CSS, late resize script retired; sitewide.php).
- Alt text: 133 portfolio thumbnails numbered (perf.php filter on Elementor content), reel facades numbered (reels.php).
- Internal links: topic clusters in Related articles for 13 guides with 3 to 5 inlinks (seo.php); /commercial-video-production/ links to /video-ad-production/ and /ctv-ads/ (fixplan-1209.php).
- IndexNow: 17 URLs (200).

## 2026-12-17 Case page cleanup (audit C3, owner: "Start case cleanup")
- Rule (casepages.php mdm_case_indexable + data/case-index.json): a case page is indexable only if it has 80+ words, is on-topic (no coaching sessions, masterminds, bootcamps, product-hunting or opinion posts), has at least 12% unique text (6-word shingles vs other case pages), and every number in its headline figures appears in its source caption.
- Result: 84 indexable (was 171). 87 noindex, follow, still live and linked from the hubs; case sitemap lists only the 84, now with lastmod. Related-case links point only to indexable cases.
- Found: 112 of 123 e-commerce cases show r/x badge figures (e.g. "4.2x ROAS" on 46) that are not in their captions. Not changed on the page; kept out of the index; flagged to owner (audit C5).
- IndexNow: 86 dropped URLs + case sitemap (200).

## 2026-12-17 Case figures from captions (audit C5, owner: "Use caption numbers")
- data/cases.json: every e-commerce result (r) and ROAS (x) now comes from the number stated in that case's own caption, reviewed case by case (spend amounts and before figures excluded). Where the caption states no result, the field is empty and the page uses a headline without a number. Old values kept in r0/x0; full backup .seo-monitor/backups/cases-2026-12-17.json. 120 cases changed; 67 now show a revenue figure, 26 a ROAS.
- data/leadgen.json: 2 fixes. Edgar case: $35 was his cost before working with us, now the caption's $7 lead cost. CRM case: $24.37 CPL not in caption, removed (1,131 leads kept).
- casepages.php: figure check reads shorthand ($148K = 148000, $1.6M, 2.3 Million).
- 5 case URLs carried old figures; renamed with one-hop 301s (mdm_case_slug_retired): dtc-brand-94500-in-21-days to ecom-and-lead-gen-video-ads-case-study; dropshipping-brand-1500-in-first-4-weeks to dropshipping-brand-1500-per-day-after-4-weeks; ecommerce-brand-156000-per-month to ecommerce-brand-133000-in-one-month; apparel-brand-74200-revenue-4-36x-roas to apparel-brand-43970-in-one-day-4-36x-roas; dtc-brand-40000-in-sales-4-2x-roas to dtc-brand-237000-per-month.
- Indexable case pages: 94 (10 e-commerce cases now pass the figure check and the shortlist). IndexNow: case sitemap URLs, renamed and retired URLs, hubs (200).

## 2026-12-17 International city pages merged (audit H8, owner: "merge the international city pages")
- 10 city pages (London, Manchester, Sydney, Melbourne, Toronto, Vancouver, Berlin, Munich, Dubai, Abu Dhabi) merged into their 5 country pages (intl-merge.php). Each country page has a "Video ads in {City}" section per city with an anchor (#london etc.), the city's facts and body sections as H3s, and up to 2 city-specific FAQs.
- City URLs: one-hop 301 to country page #city (verified, 10 of 10). Removed from the page sitemap (verified). Country titles name the cities, e.g. "Video Ad Agency UK: London, Manchester and UK-Wide". Service schema areaServed lists the Country and its Cities (verified on UK).
- In-page city links on country pages now point to the anchors (landing-intl.php). /international/ hub text: "including X and Y".
- IndexNow: 5 country, 10 city, /international/, page sitemap (200).

## 2026-12-17 Internal links to under-linked money pages (Search Console driven)
- Data: /video-ad-production/ 209 impressions, position 14 to 20 for "video ad production", but only 10 internal links; /ctv-ads/ 221 impressions, position 10 to 25, only 5 internal links. The Los Angeles page (linked sitewide) ranked 50 to 77 for the same generic queries.
- Footer column now lists Video Ad Production, UGC Ad Agency and CTV Ads (footer.php): about 270 new links each.
- Related links from 7 service landings (LA, commercial, video marketing agency, UGC ad agency, ad creative agency, social media video production, CTV) to /video-ad-production/, /ctv-ads/ and /commercial-video-production/ (linkboost-1217.php). Verified live on 6 pages.
- IndexNow: 10 URLs (200).

## 2026-12-17 Content upgrades, stage 2 (owner: "Start content upgrades")
- Target: the 3 pages closest to page 1 in Search Console (17 Nov to 14 Dec). Backlinks are handled by the owner's backlink team (owner, 17 Dec), not in this plan.
- /what-is-a-vsl/ ("vsl" pos 12.5, "vsl price" 14.5, "vsl cost" 17.6, "vsl meaning" 38): new H3 "VSL script example: the template filled in" (60 second timed script for a made-up example offer, labeled as such), new H2 "Other meanings of VSL" before the FAQ.
- /ctv-ads/ ("ctv ad production" 9.8, "connected tv ads" 10.8, "connected tv ad specs" 13, "ctv advertising cost" 52): new H2 "CTV ad specs: what to deliver" (table, platform spec sheet is the final word) and H2 "How much do CTV ads cost?" (media vs creative; no media rates published, CTV versions quoted on a call, as the existing FAQ says). 2 new FAQs (visible and in FAQ schema).
- /video-ad-production/ ("video ad production" 14, "ad production" 9.8): new H2s "What you get with every video ad we produce", "What to send us: a video ad production brief", "Video ad production vs. commercial video production" (links to commercial and CTV).
- File: inc/content-1217.php. Only facts already published on the site (prices, sizes, captions, revisions, 24 to 48 hours).
- Checks: sections live, 1 H1 per page, no horizontal overflow on iPhone 13, 0 dashes. IndexNow 3 URLs (200).

## 2026-12-17 Parent company and Google Business Profile (owner request)
- Owner: MDM is owned by VMPL (Vaishali Media Productions LLC, Rajouri Garden, New Delhi); the Google Business Profile https://share.google/mzNtE3dN27B7hNJGo is VMPL's and will be used on several VMPL sites.
- Schema (inc/parent-org.php): new Organization node #vmpl (name, alternateName VMPL, address Rajouri Garden, New Delhi, IN, sameAs = GBP link, subOrganization = MDM). MDM MarketingAgency node gets parentOrganization #vmpl. MDM's own sameAs and Wyoming address unchanged. Verified on home, contact, service, guide and case pages.
- Visible: footer line under the address on every page, and a "Parent company" line on /contact/ (footer.php, agent.php, mdm-sections.css). Checked on iPhone 13, no overflow.
- Pending: the share.google short link could not be expanded from this environment; swap in the full Google Maps link (with cid) when the owner sends it.

## 18 Dec 2026: new service pages
- Added /vsl-production/ (page 5103), /tiktok-video-ads/ (5104) and /youtube-video-ads/ (5105), built in inc/landing-new1218.php. They use published prices and facts only.
- Each page has 1 H1, a FAQPage schema block, a lead form, is indexable and in the page sitemap, and has no overflow on iPhone 13.
- Added titles and descriptions in seo.php, llms.txt and llms-full entries, a footer link (VSL Production) and Related links from UGC, CTV, social, ad creative and video marketing pages.
- The /what-is-a-vsl/ guide now links to /vsl-production/.

## 18 Dec 2026: keyword group upgrades (Search Console 15 Sep to 15 Dec)
- /ctv-ads/: title "CTV Ads: Connected TV Ad Production Agency", new H1 line, answer box names us a CTV ad production agency, new section "Choosing a CTV advertising agency: creative or media?" (table) and FAQ "Are you a CTV advertising agency?".
- /video-ad-production/: title "Video Ad Production: Process, Cost and Prices", service and price box naming ad production and advertising video production.
- /commercial-video-production/: no longer claims "advertising video production"; links to /video-ad-production/ with that anchor, so one page owns it.
- /what-is-a-vsl/: "VSL price at a glance" box after the definition, linking /vsl-production/.

## 18 Dec 2026: commercial video production upgrade
- /commercial-video-production/: title "Commercial Video Production Company: Prices and Examples", new sections "How to choose a commercial video production company" and "Commercials for local service businesses", new FAQs "What does a commercial video production company do?" and "How much does a 30 second commercial cost?".
- /tiktok-video-ads/ and /youtube-video-ads/: media wording now matches the rest of the site (run the ads yourself, through a media buyer, or ask about our team running them).

## 18 Dec 2026: video editing services upgrade
- /video-editing-services/: title "Video Editing Services From $34.97: Ads and Social Videos", new sections "Video editing prices" (table of published prices), "What footage we edit" and "Outsourced video editing for agencies" (white label), new FAQs on cost per minute, agency outsourcing and small businesses.

## 18 Dec 2026: video marketing agency upgrade
- /video-marketing-agency/: title "Video Marketing Agency and Services: Strategy to Ads", new sections "Video marketing services we offer" (hub linking 15 service pages) and "Video marketing for small and local businesses", new FAQs on services and small businesses.
- Related links to /video-marketing-agency/ added on vsl-production, tiktok-video-ads, youtube-video-ads, video-editing-services, commercial-video-production and the LA page.

## 18 Dec 2026: content creation agency upgrade
- /content-creation-agency/: title "Content Creation Agency: Video Content From $34.97", new sections "What a monthly content plan looks like" (example split of the 10 and 30 video packs, labeled as an illustration) and "Content creation by platform" (table linking TikTok, social, YouTube, VSL and CTV pages), new FAQs on organic vs. ads and small businesses.
- Related links to /content-creation-agency/ added on tiktok-video-ads, youtube-video-ads, video-editing-services, testimonial-video-ads, vsl-production and commercial-video-production.

## 20 Dec 2026: sizzle reel upgrade
- /sizzle-reel/: title "What Is a Sizzle Reel? Meaning, Template and Editing", new sections "Sizzle reel template: a 90 second structure" (timed table, labeled as an example), "What to send before a sizzle reel is edited" and "Sizzle reel vs. trailer vs. highlight reel" (table in a scroll wrapper so it fits phones), new FAQs "What is a sizzle reel in TV?" and "What makes a good sizzle reel?". Price stays quoted on a free call.

## 21 Dec 2026: ad creative agency upgrade
- /ad-creative-agency/: title "Creative Agencies for Ads: Ad Creatives From $14.97", new sections "Types of creative agencies" (table, scroll wrapper), "Ad creative prices" (published prices) and "How ad creative testing works", new FAQs "What is performance creative?" and "Do you work as a white label creative agency?", related link to /agency-owners/.

## 21 Dec 2026: footer menus
- Footer link area: main links (Home, About Us, Case Studies, Pricing, FAQ, Contact) stay visible; Services (13), Industries (10) and Locations (23) are buttons with count badges that open a titled panel on hover (desktop) or tap (mobile). Escape or a click outside closes them.
- The long "Video production in:" strip is now the Locations panel. Every link is still in the HTML, so crawlers find all service, industry and location pages.

## 21 Dec 2026: WhatsApp click counter + hero WhatsApp button
- inc/wa-clicks.php: counts clicks on every wa.me link (time, page, source, device, button; no names, numbers or IPs). Admin report at GET /wp-json/mdm/v1/wa-clicks?days=30. Also fires GA4 event whatsapp_click.
- Green "Chat on WhatsApp" button added to the hero on landing/service pages, all city pages, industry and sub-industry pages, UGC examples, agent pages and case study pages. Prefilled message names the page (e.g. "Video Production in Miami").
- Verified desktop 1440 and iPhone 13: button visible, white text, no horizontal overflow.

## 23 Dec 2026: US phone number added (owner: "+13312843670")
- Floating Call button on every page now dials +1 (331) 284-3670 (convert.php). WhatsApp buttons stay on +91 82877 82334.
- Footer contact block shows the US number under the email (footer.php). Contact page lists "Call (US)" plus WhatsApp (agent.php).
- Schema: MarketingAgency telephone = US number; contactPoint = US sales line + India line (agent.php, geo.php). llms.txt contact line updated.
- Verified live: call button, footer, contact page, schema and llms.txt.

## 2026-12-23 Daily SEO
- /video-ad-cost-calculator/ (inc/landing-new30.php): added "How to use the calculator" steps and 3 FAQs (cost to run video ads for a sale, minimum spend, cost per 3-second view). FAQ schema picks them up.
- seo-ops/plan.md, log.md, daily/2026-12-23.md created: index status of all 190 sitemap URLs.

## 2026-12-24 WhatsApp number
- All WhatsApp buttons and links now use +1 (331) 284-3670 with a greeting that names Million Dollar Media and the website. Old numbers in page content are rewritten.
