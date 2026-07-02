# dt-family-groups — E2E regression spec: base features & fields

Covers the tiles, fields, group type, and family-tree endpoint.
Relationship/connection behavior lives in `family-relationships.e2e.md`.

Browser flows run via `/dt-e2e` (Playwright MCP against a LocalWP DT site).
Prereq: DT theme active + `dt-family-groups` activated.

## 1. Contact Family tile renders
- Open any contact record: `/contacts/{id}`
- Assert a section header "Family" exists.
- Assert these field elements are present in the tile:
  `family_marital_status`, `family_issues`, `family_spouse`,
  `family_parents`, `family_children`.

## 2. Marital Status write path (end-to-end save)
- On a contact, the `#family_marital_status` element is a `dt-single-select`
  web component. Set its inner `<select>` (in shadow DOM) to `married` and
  dispatch a bubbling `change` event.
- Assert persistence: `wp post meta get {id} family_marital_status` → `married`.
- Options must be color-coded: single/married/divorced/widowed.

## 3. Family group type option
- Open `/groups/new`.
- The `group_type` field options must include `family` alongside
  `pre-group`, `group`, `church`, `team`.

## 4. Family group tile + generational tree
- Create a group with `group_type = family`, save.
- Assert a "Family" section header on the group record.
- Assert a family-tree element renders in the tile.
- Assert the page fires `GET /wp-json/dt-family-groups/v1/family-tree/{group_id}`
  and it returns `200`.

## 5. Family-tree REST endpoint contract
- `GET /wp-json/dt-family-groups/v1/family-tree/{group_id}` (auth w/ `wpApiShare.nonce`)
  returns `200` with JSON shape:
  `{ "group_id": <int>, "group_type": "family", "members": [...] }`.
- Empty group → `members: []`.

## Notes
- No console errors should appear on contact or group records.
- Connection/relationship behavior (bidirectional spouse, shared parent/child)
  is covered in `family-relationships.e2e.md`.
