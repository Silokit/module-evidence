# Instructions for agents

- Contracts first: `Silokit/contracts` at `contracts.lock.json`, then `silokit/module-core-contracts`.
  This module depends on Core only as a dev dependency (tests).
- Stay inside what this module owns (Non-financial evidence and links to audit). It never takes on: Financial evidence (the financial engine in module-ecommerce, D31 C8).
- Widen `silokit-module.json` permissions only with the code and tests that need them.
- Never Raw: no raw database, HTTP, shell or environment access outside approved adapters.
