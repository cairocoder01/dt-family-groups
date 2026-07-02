# dt-family-groups — E2E regression spec: family relationships (linked contacts)

Covers bidirectional spouse linking and the shared parent/child connection.
Base tiles/fields live in `base-features.e2e.md`.

Browser flows run via `/dt-e2e` (Playwright MCP against a LocalWP DT site).
Prereq: DT theme active + `dt-family-groups` activated.
Test data is disposable — `dt-reset-db` clears contacts/groups before future runs.

## Driving connection fields
The `family_spouse`, `family_parents`, `family_children` fields are
`dt-connection` web components (typeahead + shadow DOM).

- **UI:** click `#<field> input` (inner input, pierced via shadow DOM), type
  the target name, wait ~2s for the REST typeahead, click the matching option.
  ⚠️ A raw `li.click()` injected into the shadow root does NOT trigger the
  component's selection handler — the link won't save. Use a real Playwright
  click on the option element, or the REST path below.
- **REST (reliable):** `POST /wp-json/dt-posts/v2/contacts/{id}` with header
  `X-WP-Nonce: window.wpApiShare.nonce` and body
  `{ "<field>": { "values": [{ "value": "{target_id}" }] } }`. Expect `200`.

## 1. Bidirectional spouse link (verified)
Setting a spouse on one contact must automatically reflect on the other.

- Create Contact A ("E2E Spouse A") and Contact B ("E2E Spouse B").
- Set `family_spouse` on **B** → A (REST or UI).
- **Assert reflection:** `GET /wp-json/dt-posts/v2/contacts/{A_id}` →
  `family_spouse` contains B. The link was only set on B, so this proves it is
  bidirectional.
- **Assert UI render:** reload `/contacts/{A_id}`; `#family_spouse` `value`
  attr + rendered chip show B, linking to `/contacts/{B_id}/`.

## 2. Shared parent/child connection (verified)
Parents and children share one underlying connection
(`contacts_to_family_children`), so the relationship is consistent from both
sides — setting Children on a parent shows up as Parents on the child.

- Create a parent contact (reuse "E2E Spouse A") and a child ("E2E Child").
- Set `family_children` on the **parent** → child (REST or UI).
- **Assert reflection:** `GET /wp-json/dt-posts/v2/contacts/{child_id}` →
  `family_parents` contains the parent (and `family_children` is empty on the
  child). Viewing the same connection from the other direction yields Parents,
  not a second link.
- **Assert single backing row (no duplicate reciprocal):**
  `SELECT * FROM wp_p2p WHERE p2p_from IN ({parent},{child}) AND p2p_to IN
  ({parent},{child})` returns exactly **one** row of type
  `contacts_to_family_children` (stored child→parent).
- **Assert UI render:** reload `/contacts/{child_id}`; `#family_parents`
  shows the parent chip, linking to the parent's record.

## Notes
- No console errors should appear on any contact record during these flows.
