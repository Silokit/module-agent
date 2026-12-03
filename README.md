# silokit/module-agent: Agent

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `agent` (`$kit->extension('agent')`) |
| **Composer** | `silokit/module-agent` |
| **Platform** | Application Platform |
| **Scheduled** | Application Platform milestone ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-agent`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.5; this module approved by the BDFL on 3 Dec 2026 ([D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36)) |

## 1. Purpose

Run governed application agents (for example a shop assistant or a support bot inside an app) that call platform capabilities only through the Registry and Policy.

## 2. What this module must achieve

- Agent definitions and lifecycle
- Capability invocation through registries
- Approval gates and human handoff
- Execution limits, budgets and Policy checks
- Traceable inputs, outputs and decisions
- Safe failure and interruption

## 3. Scope and ownership

Application agent definitions, runs and their traces.

## 4. Non-responsibilities

- The Live Agent, which stays in Core (D31 C9)
- Bypassing Policy
- Writing to another module’s tables
- Being a source of truth for financial or operational state

## 5. Consumers

Applications; `module-workflow`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('agent')`), and `silokit module install agent` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- `module-context`
- Core Registry and Policy; service principals for non-human identity

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `agent.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `AgentExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `agent.run_started`, `agent.run_finished`, `agent.approval_requested`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Agents act as service principals with scoped grants. High-risk actions need explicit human approval. Every capability call is audited.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Agent definitions and run traces in the Silo database. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Denied capability calls stay denied; budgets stop runaway runs; high-risk actions wait for approval.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Agent/AgentExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §8.5.
2. Define the agent definition and run-trace schemas
3. Prove one capability call through Registry + Policy end to end
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- Which LLM providers sit behind adapters
- Budget units (tokens, calls, money)
- Every interface below is proposed until it is approved in `Silokit/contracts`.
