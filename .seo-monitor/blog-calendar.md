# Daily blog calendar: milliondollarmedia.us

One new guide every day. A scheduled task publishes the next open row each day, then submits it for indexing.

## Rules for every post

1. **Topic:** the next row marked `todo`. Mark it `done` with the date and post URL after publishing.
2. **Keyword ownership:** never the main keyword of an existing page (check `inc/seo.php` meta map first), and none of the sister-site topics:
   - roofing (roofingsystems.co);
   - legal, MVA, mass tort and Meta ads services (scalewithads.us);
   - funnels and home service lead gen (milliondollarfunnels.us);
   - SEO services (bestseocompany.us).
3. **Length and structure:**
   - 900 to 1,600 words;
   - opens with an "In short:" answer of 40 to 60 words, ending in "Updated <Month YYYY>";
   - question-style H2s;
   - at least one table or numbered list;
   - a "Frequently asked questions" H2 with 4 to 5 H3 questions (the site builds FAQPage schema from it).
4. **Facts:**
   - only published prices: $34.97 video, $44.97 AI video, $299 for 10, $349 for 10 AI, $797 for 30, $24.97 GIF, $14.97 image;
   - only results from published case studies, each linked to its /case-study/ page;
   - no invented stats, quotes, clients or testimonials.
5. **Style:** no em dashes, American English, short sentences.
6. **Links:**
   - at least 3 internal links to service pages (video-ad-agency, commercial-video-production, ecommerce-video-ads, video-marketing-agency, ugc-ads-examples, what-is-a-vsl, how-much-do-video-ads-cost, product-video-ads, industry pages);
   - 1 link to a related older guide;
   - end with a CTA to /book-your-call/.
7. **SEO fields** (REST meta):
   - `mdm_seo_title`: 60 characters or fewer, keyword first;
   - `mdm_seo_desc`: 110 to 155 characters;
   - excerpt;
   - slug = main keyword;
   - category Video Marketing (25), author 9 (DEVSYNX). Never author 4.
8. **Indexing after publish:**
   - check the page: 200, one H1, the title and description, FAQPage schema, and the URL in `post-sitemap.xml`;
   - submit the URL plus `/blogs/` and `/llms.txt` to IndexNow (Bing, Yandex and other engines; ChatGPT search uses Bing);
   - resubmit `sitemap_index.xml` in Search Console (sitemaps API, not the Indexing API);
   - run a URL Inspection after 3 days;
   - log everything in `indexing-log.md`;
   - the owner can request Google indexing by hand in Search Console for the day's URL.
9. **Do not change existing pages from the daily task**, except to add one link from the most related older post to the new one.

## Calendar

| # | Day | Main keyword | Working title | Search signal | Status |
|---|---|---|---|---|---|
| 1 | 29 Nov | video ad production | Video Ad Production: Process, Timeline and Cost | GSC: "video ad production" pos 31.7 | done 29 Nov, /video-ad-production/ |
| 2 | 29 Nov | tv commercial vs social video ads | TV Commercial vs. Social Video Ads: Which One Sells? | GSC: "tv commercial video production" pos 54 | done 29 Nov, /tv-commercial-vs-social-video-ads/ |
| 3 | 30 Nov | video ad hooks | Video Ad Hooks: 20 Examples From Real Campaigns | hooks support UGC and product pages | done 30 Nov, /video-ad-hooks/ |
| 4 | 1 Dec | how to write a video ad script | How to Write a Video Ad Script (Free Template) | script intent, supports VSL guide | done 11 Dec, /how-to-write-a-video-ad-script/ |
| 5 | 2 Dec | video ad specs | Video Ad Specs for Instagram, TikTok and YouTube (2026) | spec intent | done 11 Dec, /video-ad-specs/ |
| 6 | 3 Dec | ugc vs studio ads | UGC Ads vs. Studio Ads: Which Converts Better? | GSC: "best ugc ads" | done 11 Dec, /ugc-ads-vs-studio-ads/ |
| 7 | 4 Dec | video ad metrics | Video Ad Metrics: Hook Rate, Hold Rate and CTR Explained | testing topic (ai video ads now has its own page) | done 15 Dec, /video-ad-metrics/ |
| 8 | 5 Dec | holiday video ads | Holiday Video Ads for Ecommerce: Ideas That Sell | seasonal, December | done 15 Dec, /holiday-video-ads/ |
| 9 | 6 Dec | video ad length | How Long Should a Video Ad Be? | length questions | done 15 Dec, /how-long-should-a-video-ad-be/ |
| 10 | 7 Dec | ad creative fatigue | Ad Creative Fatigue: How to Spot It and Fix It | testing topic | done 15 Dec, /ad-creative-fatigue/ |
| 11 | 8 Dec | creative testing framework | How to Test Video Ad Creatives: A Simple Framework | testing topic | done 15 Dec, /how-to-test-video-ad-creatives/ |
| 12 | 9 Dec | ugc creator brief | UGC Creator Brief Template for Video Ads | supports /ugc-ad-agency/ (skincare now has its own page) | todo |
| 13 | 10 Dec | video ad call to action | Video Ad Call to Action Examples | supports service pages (supplements now has its own page) | todo |
| 14 | 11 Dec | fitness brand video ads | Fitness Brand Video Ads: Formats That Scale | ecom case data (fitness) | todo |
| 15 | 12 Dec | apparel video ads | Apparel and Fashion Video Ads: Examples | ecom case data (apparel) | todo |
| 16 | 13 Dec | dropshipping video ads | Dropshipping Video Ads: How to Make Them Sell | GSC dropshipping queries | todo |
| 17 | 14 Dec | testimonial video ads | Testimonial Video Ads: How to Get and Use Them | trust topic | todo |
| 18 | 15 Dec | product demo video | Product Demo Videos: Examples and Structure | supports product page | todo |
| 19 | 16 Dec | static vs video ads | Static Image Ads vs. Video Ads: When to Use Each | image and GIF products | todo |
| 20 | 17 Dec | gif ads | GIF Ads: What They Are and When They Work | GIF product | todo |
| 21 | 18 Dec | explainer video ads | Explainer Video Ads: Structure and Examples | supports /ai-video-ads/ (med spa now has its own page) | todo |
| 22 | 19 Dec | real estate listing video ideas | Real Estate Listing Video Ideas That Get Leads | GSC: "real estate video mailers" | todo |
| 23 | 20 Dec | saas demo video ads | SaaS Video Ads: Demo and Explainer Examples | SaaS case data | todo |
| 24 | 21 Dec | coaching video ads | Video Ads for Coaches: What to Make First | coaching case data | todo |
| 25 | 22 Dec | white label video ads | White Label Video Ads: How Agencies Resell Creative | agency case data | todo |
| 26 | 23 Dec | repurpose video ads | How to Repurpose One Video Ad Across Platforms | placement topic (agency vs freelancer now has its own page) | todo |
| 27 | 24 Dec | how to brief a video editor | How to Brief a Video Ad Agency or Editor | process topic | todo |
| 28 | 25 Dec | youtube shorts ads | YouTube Shorts Ads: Formats and Tips | placement topic | todo |
| 29 | 26 Dec | video ads for local businesses | Video Ads for Local Businesses: A Starter Guide | LA page support | todo |
| 30 | 27 Dec | video ad examples by industry | Video Ad Examples by Industry (With Results) | supports portfolio | todo |

After day 30, a new calendar is built from the Search Console queries those posts start to get. Topics with impressions get a second, deeper post.
