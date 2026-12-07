# Changelog

All notable changes to `mcp-client` will be documented in this file.

## 0.7.1 - 2026-12-07

### What's Changed

* build(deps): bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 by @dependabot[bot] in https://github.com/swisnl/mcp-client/pull/20
* build(deps): bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 by @dependabot[bot] in https://github.com/swisnl/mcp-client/pull/21
* build(deps): bump actions/checkout from 6 to 7 by @dependabot[bot] in https://github.com/swisnl/mcp-client/pull/22
* fix: send the initialized notification without an id and handle failures by @jely2002 in https://github.com/swisnl/mcp-client/pull/27

### New Contributors

* @jely2002 made their first contribution in https://github.com/swisnl/mcp-client/pull/27

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.7.0...0.7.1

## 0.7.0 - 2026-03-02

### What's Changed

* Support streamed JSON body in StreamableHttpTransporter by @ATLCTO in https://github.com/swisnl/mcp-client/pull/19

### New Contributors

* @ATLCTO made their first contribution in https://github.com/swisnl/mcp-client/pull/19

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.6.1...0.7.0

## 0.6.1 - 2026-02-19

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.6.0...0.6.1

- Fix: Empty `_metadata` is not allowed, do not send Metadata when empty joris A minute ago
- Fix: `data` returned within a JsonRpc Error is not always an array, cast to array joris 5 minutes ago

## 0.6.0 - 2026-02-18

### What's Changed

* Fix Streamable HTTP response dispatch and request awaiting lifecycle by @jormeijer in https://github.com/swisnl/mcp-client/pull/17

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.5.1...0.6.0

## 0.5.1 - 2026-02-17

### What's Changed

* feat: Add support for custom headers by @jormeijer in https://github.com/swisnl/mcp-client/pull/15

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.5.0...0.5.1

## 0.5.0 - 2026-01-05

### What's Changed

* build(deps): bump actions/checkout from 5 to 6 by @dependabot[bot] in https://github.com/swisnl/mcp-client/pull/12
* build(deps): bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot[bot] in https://github.com/swisnl/mcp-client/pull/13
* Remove unsupported roots capabilities by @andrewbelcher in https://github.com/swisnl/mcp-client/pull/14

### New Contributors

* @andrewbelcher made their first contribution in https://github.com/swisnl/mcp-client/pull/14

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.4.0...0.5.0

## 0.4.0 - 2025-11-07

### What's Changed

* Add support for `_meta`
* build(deps): bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot[bot] in https://github.com/swisnl/mcp-client/pull/9
* build(deps): bump actions/checkout from 4 to 5 by @dependabot[bot] in https://github.com/swisnl/mcp-client/pull/10
* build(deps): bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot[bot] in https://github.com/swisnl/mcp-client/pull/11

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.3.0...0.4.0

## 0.3.0 - 2025-05-21

### What's Changed

* fix: 2025-03-26 Schema compatibility by @jormeijer in https://github.com/swisnl/mcp-client/pull/6

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.2.2...0.3.0

## 0.2.2 - 2025-05-19

### What's Changed

* fix: GetPromptResults should be compatible with the actual schema by @jormeijer in https://github.com/swisnl/mcp-client/pull/5

### New Contributors

* @jormeijer made their first contribution in https://github.com/swisnl/mcp-client/pull/5

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.2.1...0.2.2

## 0.2.1 - 2025-05-14

### What's Changed

* fix wrong serialization of empty object (issue #2) by @ppetermann in https://github.com/swisnl/mcp-client/pull/3

### New Contributors

* @ppetermann made their first contribution in https://github.com/swisnl/mcp-client/pull/3

**Full Changelog**: https://github.com/swisnl/mcp-client/compare/0.2.0...0.2.1

## 0.1.0 - 2025-03-31

A PHP client library for interacting with Model Context Protocol (MCP) servers.
