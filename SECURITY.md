# Security policy

## Supported versions

Only the latest release of Épure receives security fixes. Épure supports Moodle 4.5 LTS to 5.3 and IOMAD 4.5 to 5.2.

## Reporting a vulnerability

Please do not open a public issue for a security problem. Report it privately with GitHub's private vulnerability
reporting: on this repository, **Security** › **Report a vulnerability**. Describe the version of Épure and of Moodle
or IOMAD, the steps to reproduce, and what an attacker could do.

You will get an answer within a week. Once fixed, the vulnerability is described in [CHANGES.md](CHANGES.md) with the
version that fixes it, and credited to you if you wish.

## What Épure does to stay safe

- Every parameter is read with `optional_param()` or `required_param()` and a type; every query is parameterised.
- Every action that changes something checks the session key (`require_sesskey()`) and the capability of the user.
- Texts written by administrators and IOMAD company managers are cleaned by Moodle (`format_text()`) before display.
- The documents checked by the accessibility guide are read with budgets against zip bombs, and their XML without
  network access (`LIBXML_NONET`).
- The page of verification of « My summary » (`/theme/epure/verify.php`, open without logging in) shows a document only
  to whoever has its code (about 59 bits of chance), and stops an address that tries 20 codes not found within ten
  minutes.
- The quick search of the visitors (`theme_epure_quick_search_public`, open without logging in on a site that does not
  require it) searches only what a visitor already sees (the visible courses of the catalogue, the categories, the
  public pages), from two characters, six results a group at most, and nothing with IOMAD. The same query is answered
  from Moodle's cache for five minutes, so that a robot going through the catalogue costs a read of the cache rather
  than a search.
- Every other web service of the theme requires a login, validates its context and checks the capability of the user.
- The service worker of the web app covers the whole site on purpose: it only answers navigations whose network fails,
  with the « offline » page, and caches nothing else.
- No external service is called; no secret is stored in the code.

## Support

What is supported (Moodle, IOMAD, PHP, databases), how releases are made, what the theme brings besides the look
(tables, scheduled tasks, web services, caches) and what it opens without logging in:
[docs/Support-et-sécurité.md](docs/Support-et-s%C3%A9curit%C3%A9.md) (in French). Épure is free software, maintained
without a support contract: answers are given on a best-effort basis, security problems first.
