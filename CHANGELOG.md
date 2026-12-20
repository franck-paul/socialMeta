# Changelog

## 9.2.1 — 2026-12-20

- Fix installation/update (dropping no longer used parameter)

## 9.2 — 2026-12-20

- Remove oldies (Google+ meta)
- Fix date format in JSON-LD block

## 9.1 — 2026-12-19

- Add form monitoring

## 9.0 — 2026-11-08

- Fix version number which have not been merged from main branch
- Cope with home page (paginated and static)
- Add JSON-LD metadata option
- Use aria...() method rather than extra(), DC 2.40+

## 8.3 — 2026-09-30

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 8.2 — 2026-09-28

- Cope with home page (paginated and static)

## 8.1 — 2026-09-28

- Fix class name (html:: should be Html::)
- Add JSON-LD metadata option
- Enforces some verification before registering module

## 8.0 — 2026-08-03

- Use App::url()-&gt;isType() where it is relevant
- Avoid using magic methods for user preferences and blog settings (2.39+)
- Use MetaRecord::strField(), MetaRecord::intField() and MetaRecord::boolField() whenever is possible
- Review some variable names

## 7.6 — 2026-03-04

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 7.5 — 2026-01-27

- Manage page reviewed (thanks Vero for inspiration)

## 7.4 — 2025-12-30

- Remove HTML comments in output

## 7.3 — 2025-12-06

- Ensure that account begins with a @ (as in @myself@mastodon.instance) for fediverse:creator meta

## 7.2 — 2025-10-12

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 7.1 — 2025-09-22

- Use backend services rather than static calls

## 7.0 — 2025-09-07

- DC 2.36 compliance

## 6.1.1 — 2025-05-16

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 6.1 — 2025-05-07

- Cope with preview context

## 6.0 — 2025-03-06

- Add social meta for other contexts than post/page, addresses #5

## 5.4 — 2025-02-26

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.3 — 2024-08-22

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.2.1 — 2024-07-03

- Remove first @ in mastodon @name@domain account (see https://github.com/mastodon/mastodon/pull/30398)

## 5.2 — 2024-07-03

- Add mastodon account (suggestion from biou, see https://blog.joinmastodon.org/2024/07/highlighting-journalism-on-mastodon/)

## 5.1 — 2023-10-27

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.0 — 2023-10-24

- Use instanced item constants rather than interface ones
- 2.28 compliance

## 4.0 — 2023-08-26

- Dotclear 2.27 compliance, PHP 8.1+

## 3.1.2 — 2023-06-27

- Add local static $init variable

## 3.1.1 — 2023-06-26

- Use static rather than self

## 3.1 — 2023-06-20

- Use dcCore::app()-&gt;adminurl-&gt;redirect() rather than Http::redirect()

## 3.0.1 — 2023-06-12

- Don't do things in frontend if plugin disabled

## 3.0 — 2023-05-26

- Switch to namespace
- Prepare 2.26
- Remove HTML element from blog description
- 2.26+
- Use (new formXXX()) and use formNote()
- Use formXXX::init()

## 2.0 — 2023-02-27

- 2.25 compliance

## 1.1 — 2022-12-18

- 2.24 compliance

## 1.0 — 2022-11-30

- Dotclear 2.24 compliance

## 0.7 — 2022-08-10

- Update default branch in _define.php for alternative repository
- Add alternative repository

## 0.6 — 2021-09-06

- Replace mentions to Google+ by Google (search engine)
- a11y fix

## 0.5.1 — 2020-02-17

- Publish 5.1 (dotaddict empty zip)
- Rename readme.md to README.md

## 0.5 — 2020-02-15

- Back to 0.5 as it has never been published
- Add support URL
- Prepare the 0.6 release
- Add a behaviour (socialMetaMedia) to let 3rd party plugins the opportunity to give an alternate media
- short notation for array (array() → [])

## 0.4 — 2017-11-10

- Add default image (used if no image found in content) in meta

## 0.3.4 — 2017-03-20

- Switch from small to medium thumbnail for image in meta (recommended at least by Facebook and Twitter)

## 0.3.3 — 2016-10-24

- 0.3.3 release
- og:type missing, thanks Stéphane (http://www.ledauphin.org/)

## 0.3.2 — 2016-10-04

- Some bugfixes
- Using dcPage::cssLoad, dcPage::jsLoad and dcPage::getPF is a better way to load plugin resources

## 0.3.1 — 2015-10-17

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 0.3 — 2015-10-17

- Add photoblog and description options
- Add options for Facebook/Google+/Twitter meta insertion

## 0.2 — 2014-01-18

- Orthodox way to insert HTML comment is better for validation
- Insert image URL and Twitter account only if they exist

## 0.1 — 2014-01-17

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.
