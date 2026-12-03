# Evidence: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.7.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-evidence
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-evidence ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** Non-financial evidence records and their links.

**Does not own:**

- Financial evidence, which stays with the financial engine (D31 C8)
- Replacing the owning domain’s authoritative record

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).
