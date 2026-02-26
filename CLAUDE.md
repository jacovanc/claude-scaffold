# Development Policy

## TDD is Mandatory

This project enforces strict test-first development. No exceptions.

## Workflow (Definition of Done)

1. **Write a failing test** — before writing any production code
2. **Run `./run test`** — confirm it fails for the right reason
3. **Write minimal code** to make the test pass
4. **Run `./run test`** — confirm green
5. **Refactor** only after all tests are green
6. **Run `./run test`** — confirm still green

## Rules

- Never modify production code (`src/`) without a corresponding test change
- Never skip or delete tests to make the suite pass
- Keep changes small and incremental — one behavior at a time
- Run `./run test` locally after every change (the Claude hook enforces this automatically)
- If a test is hard to write, the design is wrong — simplify the code, not the test

## Commands

```
./run test   # run all tests
./run lint   # run linter
./run fmt    # run formatter
```
