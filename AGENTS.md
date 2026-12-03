# Instructions for agents

- Contracts first: `Silokit/contracts` at `contracts.lock.json`, then `silokit/module-core-contracts`.
  This module depends on Core only as a dev dependency (tests).
- Stay inside what this module owns (Application agents and governed capability calls). It never takes on: The Live Agent (stays in Core, D31 C9).
- Widen `silokit-module.json` permissions only with the code and tests that need them.
- Never Raw: no raw database, HTTP, shell or environment access outside approved adapters.
