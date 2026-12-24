# Ban list fixture

Same format a project keeps its own list in.

```banned-hard
# literal, whole word
honest
# since-stamped entries still apply to a draft
since:2026_09_30_172118 re:\bsmell(?:s|ed|ing|y)?\b
re:\blanding\b(?!\s+pages?)
```

```banned-once
actually
# The pilcrow is the block-edge mark: this entry also matches at the start of a paragraph or list item
re:(?:^|[.!?:;¶]\s+)here(?: is|'s)\b
```

```banned-allow
# A cited report title
Honest Signals Report
```
