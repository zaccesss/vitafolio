# Threat model

A threat model is a plain list of what could go wrong and what stops it. This page says what Vitafolio protects, who
might try to get at it, every way in and the test that proves each lock works. It describes how the site is meant to
behave. A hole is never written here: report one through the [security policy](../SECURITY.md).

## What this is

Vitafolio is a website where people build a CV and decide who can see it. It runs as one Laravel app with one database.
It keeps files at an image host, sends mail through a mail service and lets people sign in with a password, a passkey or
another site's account.

## What is protected

| What | What goes wrong if it gets out or gets changed |
| --- | --- |
| Private and unlisted CVs and letters | A home town, a phone number or a job search is seen by someone who should not see it |
| Email addresses | Owners get spam or are found by someone they are hiding from |
| Accounts | Somebody else edits, publishes or deletes a person's CV in their name |
| Support tickets and their pictures | A private conversation is read |
| Uploaded files | A file runs code in a visitor's browser under the site's name |
| The service | It stops answering or runs up a bill |
| Keys and secrets | All of the above at once |

## Who might try

| Who | What they can do |
| --- | --- |
| A stranger or a scanner | Open any address, send any form and send it as often as the limits allow |
| Someone signed in | All of that, plus guess at other people's CVs, tickets and endorsements |
| Someone with a borrowed phone or laptop | Act as a person who is already signed in, without knowing the password |
| Someone who controls an email address or an account on another site | Try to join it to an account that is not theirs |
| Whoever writes a CV, a letter, an advert or a message | Put markup, links or code in text that other people read |
| A bad package or build step | Run inside the app or the image that is shipped |

An admin is trusted to moderate. The host, the mail service and the sign-in sites are trusted to do their own job.

## Ways in, what stops them and the proof

| Way in | What must always be true | Proof |
| --- | --- | --- |
| Any public address | Odd input gets a page or a refusal and never a server error | `test_every_public_address_has_an_answer_written_down`, `test_odd_values_get_the_answer_written_down` |
| A CV's address | A private or hidden CV looks as if it does not exist to everyone but its owner and admins | `test_a_private_cv_is_only_seen_by_its_owner_and_admins`, `test_hidden_cvs_and_suspended_accounts_disappear` |
| A CV's files | The file, the Word copy and the letter follow the CV's own setting | `test_a_private_cvs_file_stays_private`, `test_a_private_cv_cannot_be_downloaded_by_someone_else`, `test_the_letter_follows_the_cv_visibility` |
| The editor | Only the owner can change a CV | `test_nobody_can_change_someone_elses_cv`, `test_only_the_owner_can_change_a_letter` |
| Sign-in | Guessing is slowed down. A made-up address in a header does not get round the limit | `test_changing_the_forwarded_header_does_not_dodge_a_rate_limit` |
| Forgotten password | The answer never says whether an address has an account | `test_forgot_password_answers_the_same_for_unknown_addresses` |
| Signing in through another site | An unproven email address never joins an existing account | `test_an_unverified_google_email_does_not_join_an_account`, `test_microsoft_never_takes_over_an_account_by_email` |
| A borrowed device | Changing the email address needs the password. A new password signs the other devices out and tells the owner | `test_changing_the_email_needs_the_password`, `test_a_password_change_ends_other_devices_and_emails_the_owner` |
| Forms that ask for the password | Only text is ever compared with it | `test_a_list_as_the_current_password_is_refused_on_every_form_that_asks_for_it` |
| A support ticket's link | The ticket opens with its own link or for its owner and for nobody else | `test_a_visitor_opens_a_ticket_and_reaches_it_only_with_the_private_link`, `test_other_people_cannot_see_a_ticket_and_admins_get_a_queue` |
| Text people write | It is shown as text. It never runs | `test_markdown_never_runs_script`, `test_links_are_tagged_and_cv_text_is_never_read_as_markup`, `test_every_page_carries_a_strict_policy` |
| Uploads | A file is what it says it is, within its size and served so that nothing in it can run | `test_a_file_pretending_to_be_a_pdf_is_refused`, `test_a_pdf_is_stored_and_served_with_a_locked_down_policy`, `test_a_word_file_that_expands_too_far_is_refused` |
| Contact and report forms | A robot has to pass the security check | `test_the_contact_form_needs_the_security_check`, `test_a_cv_report_needs_the_security_check` |
| Endorsements | One appears only after the CV's owner says yes | `test_pending_endorsements_never_show_to_anyone_but_their_writer`, `test_only_the_owner_decides_and_endorsements_stay_under_their_own_cv` |
| Moderation pages | Members cannot open them | `test_members_cannot_reach_moderation` |
| Scheduled jobs | They run only with their token | `test_cron_needs_its_token`, `test_the_feed_does_not_exist_without_a_token_and_refuses_a_wrong_one` |
| The language menu and other redirects | They never send a person to another site | `test_the_menu_never_sends_people_to_another_site`, `test_the_language_page_never_returns_to_another_site` |
| Packages and the image | Known holes stop a release. The image runs without root | The package audits and the image scan in [CI](../.github/workflows/README.md) |

## What is accepted

- **Anyone with the link can open an unlisted CV.** That is what unlisted means. The page is kept out of search.
- **A public CV can be copied.** Its owner chose to make it public.
- **A very large flood of traffic can slow the site down.** The limits stop one visitor and not a crowd of machines.
- **Someone who has a person's unlocked device can read what that person can read.** They still cannot change the email
  address or the password.
- **A fault inside a trusted service is theirs to fix.** The [incident steps](DOCUMENTATION.md#incident-response) say what
  happens here when one has a breach.

## Keeping this true

A change that adds a page, a form, a file type or a kind of person adds its row and its test in the same pull request.
The test suite fails when a public address has no answer written down or when a test named here is gone. When the code
and this page disagree, the code is what happens: fix whichever is wrong.
