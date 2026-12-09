# Polls
Currently only used for queries the active polls. Should be extended to allow full CRUD over HTTP. Currently, the producers operate directly on the DB, but this is incredibly inflexible.

Method | URI
-|-
`GET` | /polls/active
