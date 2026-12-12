# Fairu PHP & Laravel SDK

- Start with [the client example](README.md#graphql-quickstart-for-agents) and [the offline catalog](operations.json). Use exact keys, argument types, required arguments and the selected fields. Do not invent helpers or assume every field is selected.
- Use ApiOperations::discover to find reads first. A mutation requires user intent and appropriate permissions. Never retry a write blindly.
- Use [synthetic requests and responses](tests/fixtures/api.json) for tests. Cover empty results, pagination, missing arguments and errors. Keep tokens, personal data and temporary URLs out of prompts and logs.
- Regenerate with `php scripts/sync-api.php`. Review output changes and run the offline suite before shipping.

```sh
vendor/bin/pest
php scripts/benchmark.php
```
