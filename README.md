# silokit/module-evidence: Evidence

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `evidence` (`$kit->extension('evidence')`) |
| **Composer** | `silokit/module-evidence` |
| **Platform** | Application Platform |
| **Scheduled** | Application Platform milestone ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-evidence`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §8.7; this module approved by the BDFL on 3 Dec 2026 ([D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36)) |

## 1. Purpose

Store and link the evidence behind decisions, compliance, disputes and operational actions, such as gig proof, KYC documents or dispute photos.

## 2. What this module must achieve

- Evidence references and metadata
- Provenance, timestamps and integrity information
- Evidence retention and access controls
- Links to audit events and domain records
- Evidence lifecycle and export contracts

## 3. Scope and ownership

Non-financial evidence records and their links.

## 4. Non-responsibilities

- Financial evidence, which stays with the financial engine (D31 C8)
- Replacing the owning domain’s authoritative record

## 5. Consumers

`module-gigs` (proof of work), `module-launch` (KYC, disputes), support. Applications never import this module's classes: they reach it through Core
(`$kit->extension('evidence')`), and `silokit module install evidence` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- `module-storage` contracts for the files
- Core Audit

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `evidence.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `EvidenceExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `evidence.attached`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Evidence access is Policy-controlled and audited. Integrity hashes are recorded at intake.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Evidence metadata in the Silo database; content in storage. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Integrity verification; access denied across Silos; retention honoured.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Evidence/EvidenceExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §8.7.
2. Define the evidence reference schema
3. Agree the boundary with financial evidence in `module-ecommerce`
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- Retention periods per evidence type
- Every interface below is proposed until it is approved in `Silokit/contracts`.
