# Security source review

For each feature, inspect every entry point and trace untrusted input to storage and output. Check capabilities independently of nonces. Check input validation, sanitization, contextual escaping, prepared SQL, direct file access guards, safe redirects and remote requests. Check that source and logs do not disclose secrets. Record findings and reviewed commit. Do not execute active security scans or authenticated production requests. No implementation exists yet; results are NOT EXECUTED.
