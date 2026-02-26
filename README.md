# scaffold

A minimal, stack-agnostic TDD development scaffold with automated test execution via Claude hooks.

## Usage

```bash
./run test   # run all tests
./run lint   # run linter
./run fmt    # run formatter (check or fix)
```

## One-Time Setup

If the scripts are not executable, run:

```bash
chmod +x run scripts/*.sh
```

## How the Claude Hook Works

After every file edit or write, Claude automatically runs `./run test`. This gives you immediate feedback without having to manually trigger the test suite — failing tests surface instantly.

## Initializing a Stack

This scaffold has no language or tooling configured yet. Tell Claude which stack to use:

- "Initialize this as Node + Vitest"
- "Initialize this as PHP + PHPUnit"
- "Initialize this as .NET + xUnit"
- "Initialize this as Python + pytest"
- "Initialize this as Go + testing"

Claude will install dependencies and wire up `scripts/test.sh`, `scripts/lint.sh`, and `scripts/fmt.sh` for that stack.

## TDD Workflow

1. Write a failing test in `tests/`
2. Run `./run test` — confirm it fails
3. Write minimal code in `src/` to make it pass
4. Run `./run test` — confirm green
5. Refactor only after green

See [CLAUDE.md](CLAUDE.md) for the full policy.
