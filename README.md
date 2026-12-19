# Elementor Pro Forms to GoHighLevel

This WordPress plugin adds a GoHighLevel action to Elementor Pro forms. It builds a contact request from the form fields and the configured HighLevel location. Start with the [plugin setup notes](elementor-gohighlevel-v2/README.md) and check the [form action source](elementor-gohighlevel-v2/form-actions/gohighlevel.php) for the mapping used by this checkout.

## Check the field mapping

Map the required email field to the **field ID**, not the visible label. For tracking fields the action checks the configured mapping first, then looks for a field with the matching UTM ID. The values must actually be present in the submitted form.

| Form field ID | Outgoing request key |
| --- | --- |
| `utm_source` | `source` |
| `utm_medium` | `medium` |
| `utm_campaign` | `campaign` |
| `utm_content` | `adgroup` |
| `utm_term` | `keyword` |

These are request keys, not a guarantee that the current API will accept or store every value. Check the saved contact as well as the WordPress log.

## Test a returning lead

Use a staging site and an isolated test location with outbound messages disabled. Use synthetic data, and keep credentials and contact logs out of screenshots and issues.

1. Submit a test record with a unique test email, `utm_source=demo` and `utm_campaign=spring`. Check the location, contact ID, tags and saved campaign.
2. Submit the same email with `utm_campaign=summer`. Compare the contact ID and the campaign value with the first submission. Decide whether your reporting needs first-touch or latest-touch attribution.
3. Check the workflow history separately. One contact can still enter a workflow twice. If two contacts appear, [trace duplicate records from forms and integrations](https://earif.com/blogs/learning-cave/prevent-duplicate-crm-contacts-forms-integrations) before merging anything.

The action attempts an email lookup and update on a duplicate response. That is different from preventing a second form submission or a second workflow run.

## After contact capture

A saved contact does not confirm an appointment. If the form leads to a booking, test the [form, calendar and pipeline handoff](https://earif.com/pages/gohighlevel-form-calendar-pipeline) with a booked lead and a lead who leaves before choosing a time.

Before enabling reminders, multiply the expected number of bookings by the reminders per booking. Use those volumes in the [GoHighLevel cost calculator](https://gcc.earif.com/) to estimate messaging costs. Check the rates for your location before budgeting.
