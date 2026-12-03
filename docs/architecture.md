# Agent: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.5.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-agent
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-agent ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** Application agent definitions, runs and their traces.

**Does not own:**

- The Live Agent, which stays in Core (D31 C9)
- Bypassing Policy
- Writing to another module’s tables
- Being a source of truth for financial or operational state

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).
