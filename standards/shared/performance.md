# Performance and Reliability Standard

**Scope:** All source changes, including applications, interfaces, data operations, and background work.

Performance is a design requirement, not a final optional optimization.
Use current supported platform features when they meet compatibility and project needs.
Do not claim performance gains without measured evidence.

Use only sections applicable to the task and approved project policy.
Record excluded checks with reasons in the verification plan.
Git evidence uses commits and PRs. Directory evidence uses saved review records and manifests with content hashes.
Run selected tools in the recorded environment, working directory, and installed location.
Reuse existing approvals within their recorded scope.

## 1. Required impact assessment

1. Assess performance before each source change and during independent code review.
2. Identify affected user actions, data paths, assets, or background operations.
3. Record `NO MATERIAL IMPACT EXPECTED`, `MEASUREMENT REQUIRED`, or `NOT VERIFIED`.
4. Give a concrete reason for a no-impact assessment.
5. Select representative workloads and approved limits when measurement is required.
6. Measure a baseline before modifying existing performance-sensitive behavior.
7. Measure the new feature against its approved target when no baseline exists.
8. Treat a missing required tool, baseline, or measurement as NOT VERIFIED.
9. Do not report a theoretical optimization as a measured improvement.

A change to documentation alone can have no source-code performance impact.
A presentation change does not automatically qualify for that result.

## 2. Decision priorities

1. Preserve security and correctness before optimizing any operation.
2. Preserve accessibility, reliability, and approved behavior.
3. Meet performance and resource limits with a maintainable design.
4. Prefer clear code when competing implementations perform similarly.
5. Do not accept a regression solely to reduce delivery time or use a new technique.
6. Present measurements and obtain human approval for material tradeoffs.
7. Stop when two mandatory requirements cannot both be met.

## 3. Measurement procedure

1. Record the user action or job, input size, and expected concurrency.
2. Record runtime, hardware, database, browser, and relevant configuration.
3. Use a repeatable workload and non-sensitive representative data.
4. Separate cold-start measurements from warm-state measurements.
5. Record sample count, median and p95 latency when repeated operations apply.
6. Record memory, CPU, I/O, query count, requests, and transferred bytes as applicable.
7. Compare changed behavior against the same workload and environment.
8. Record the exact command, commit, results, and important limits.
9. Investigate regressions before acceptance.

A local benchmark describes only its tested environment.
Do not use it as proof of production capacity.

## 4. Server, API, and data efficiency

1. Select efficient algorithms and data structures for realistic input sizes.
2. Avoid repeated parsing, serialization, allocations, and unnecessary computation.
3. Prevent N+1 queries and avoid database reads without approved bounds.
4. Inspect query plans and index costs when data access can grow.
5. Paginate or stream large responses, files, and result sets.
6. Minimize redundant network requests and excessive response payloads.
7. Set approved timeouts, retries, concurrency, and memory limits.
8. Use caching only with correct invalidation and authorization rules.
9. Keep network work outside durable database transactions where possible.
10. Check error rate and data integrity alongside latency.

## 5. Interface performance

1. Measure important user actions with representative data and devices.
2. Review rendering cost, startup time, memory, and transferred bytes as applicable.
3. Measure visible shifts and input responsiveness when the platform supports them.
4. Review repeated work and unnecessary resource delivery to user interfaces.
5. Preserve accessibility, correct navigation, and recovery during optimization.
6. Apply the selected interface technology guides for exact loading and rendering rules.
7. Set project targets from the active platform's supported performance metrics.
8. Test affected flows before accepting a material performance change.

## Resource budgets

1. Define approved limits for affected CPU, memory, network, storage, and query work.
2. Include low-power devices and slow networks when the product supports them.
3. Use an approved baseline or a target for each performance-sensitive change.
4. Record warm and cold loads when caching changes the result.
5. Include error rates and stale data behavior with latency measurements.
6. Block an unapproved material regression, even when other tests pass.
7. If a required measurement cannot run, mark the acceptance gate FAIL.
8. Do not replace a missing measurement with an LLM estimate.

## 6. Reliability and recovery

1. Define the failure state for each critical external dependency.
2. Make repeated state changes safe when retries can repeat an operation.
3. Use durable checkpoints for resumable work when applicable.
4. Bound memory and temporary disk use for uncontrolled inputs.
5. Verify that a failure cannot leave partial protected state.
6. Define safe restarts for background workers.
7. Test recovery after an intentional failure in an isolated environment.

## 7. Review and acceptance

1. Require an impact assessment for every source-code pull request.
2. Require measurements when the assessment identifies material possible impact.
3. Review latency, error rate, memory, CPU, I/O, queries, and UI metrics as applicable.
4. Check affected screens and workflows after shared interface changes.
5. Reject an unapproved material regression or a missed mandatory performance target.
6. Reject a required measurement that did not run; record NOT VERIFIED.
7. Require reviewer approval for a justified no-impact assessment.
8. Record the reviewer, tested commit, results, and any authorized exception.

