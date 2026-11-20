# Premise: what a "so" has to stand on

[`causal-chain.md`](causal-chain.md) asks that the reader can put "so" or "but" between any two blocks. [`reader-payoff.md`](reader-payoff.md) asks that the last "so" names something the reader would pay for. Neither asks whether the "so" is true. A chain can hold at every joint and end on a payoff, and still hand the reader a conclusion that claims more than the page showed: one ruling becomes "a court will", one outage becomes "an outage costs", a reported cause becomes the cause.

The owner asked for this half on 2026-11-20, after an audit of ten published posts and twenty content images. About one closing sentence in nine claimed more than its section had established, and most of those turned one case into a general rule.

**Scope.** The same copy the chain rule covers: posts, pages, package and industry copy, emails, teaser cards, meta descriptions, and the text drawn on a content image. Code comments and instruction text stay as they are.

## The rule

**A conclusion is earned, scoped and no firmer than its weakest premise.** A "so" has two things under it: a case (what happened, what was measured, what a source said) and a reason that case leads where the sentence says it leads. Both are on the page above the conclusion, or the reason is one the reader already grants without being told. The conclusion then says as much as those two support and no more.

This is the old shape of an argument (a general reason, a particular case, what follows), used as a test and kept off the page. The reader sees ordinary sentences. The causal-chain rule already struck "Therefore:" as a label; a premise announced as "The principle:" or a three-line syllogism set out in the copy is the same fault.

## The three tests

Run them on the closing sentence of each section, on each owner line, on the last TL;DR bullet and on any line that will be drawn on an image. They come after the chain tests and the payoff test.

### 1. Because

For the "so", write the "because" sentence that licenses it. Then look for that sentence above the conclusion.

- It is on the page: pass.
- It is not on the page, and any reader would grant it unprompted ("a customer who gets no reply assumes they were ignored"): pass.
- It is not on the page, and a reader could fairly ask "why?": the premise is missing.

> During this outage sign-in worked and mailboxes did not, so a reset changes nothing and risks a lockout when service returns.

"Changes nothing" has its because one clause earlier. "Risks a lockout" has none anywhere on the page, and a reader cannot supply it. The fix is the reason, with its source, or the clause comes out.

A missing premise is usually one level down, the same place `causal-chain.md` finds a missing link: the log row, the setting, the line of the ruling.

### 2. Scope

Compare how much the conclusion covers with how much the premises cover. One dated case supports a statement about that case, and an instruction the reader can weigh for themselves. It does not support a statement about every case or about what will happen next.

| The page showed                                                  | The close claimed                                                                                    | A close the page supports                                                       |
| ---------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- |
| One tribunal held one airline to what the airline's chatbot said | "A court will find the company"                                                                      | "The tribunal held Air Canada to the chatbot's answer"                          |
| One outage took 15 hours to diagnose and nine to fix             | "an outage at this scale costs a working day"                                                        | "this one cost a working day"                                                   |
| One company's patch alert reached people who read it as information only         | "put one name beside each deliverable, and the next alert reaches someone whose job is to act on it" | "put one name beside each deliverable, so the next alert has an owner to reach" |

Words that widen a claim, worth a second look whenever they sit in a closing sentence: will, every, all, any, each, either way, the next, none, no one, most, anyone, whoever, whenever.

Narrow by naming the case, not by adding "may" or "might". "That tribunal", "this outage", "on these inputs", "on our own site" keep the sentence firm and make it true. A hedge on every verb reads as doubt about the facts, which is a different claim.

The strongest form of a general conclusion that is still true is a conditional with its condition stated:

> if a day without replies costs more than a year of one extra mailbox, keep the spare

A close can also draw its own boundary, and the piece is stronger for it:

> Our clean log says nothing about your server, though.

**A cut can change the scope.** Shortening a sentence for a heading, a TL;DR bullet, a meta description or an image can drop the condition that made it true. "A one-in-six chance of losing more than $100,000" was true in the article "on these inputs" and is a different claim without them. When the short form cannot carry the condition, the nearest text the reader sees with it does: the caption, the sentence beside the picture, the next bullet.

### 3. Status

Every premise has a status, and the conclusion inherits the weakest one.

| Status       | What it is                                                              | How the conclusion may be worded                                                         |
| ------------ | ----------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| **Measured** | We ran it for this piece; the method line says how and when             | As a finding about what was measured: "on our own site", "across 37 scans"               |
| **Sourced**  | A named primary or established source says so, linked in the same block | As that source's statement, at the source's own strength                                 |
| **Disputed** | A source reports it and a party denies it, or two sources disagree      | With the dispute in the same paragraph; the conclusion rests on what both accounts share |
| **Assumed**  | Nobody on the page showed it                                            | As an expectation ("tends to", "we expect"), or it gets a source, or it comes out        |

A disputed premise is not a weak one to hide. Often the dispute is the finding. A reported outage that the company blames on an employee and its sources blame on an AI agent supports "record who approved each step" under either account, because both accounts are an argument about who approved what. Draw the conclusion from the part nobody contests.

**A claim about what has not happened is dated.** "No power test has been published" was true on the day it was checked and is wrong the day a test appears. State the date with it, in the sentence or in the caption under the image that carries it.

## By block

| Block                                 | How the rule applies                                                                                                                               |
| ------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| Closing sentence of a section         | All three tests. This is where a conclusion most often outruns its section.                                                                        |
| Owner line                            | All three. "We measured this on our own site" sets the scope; the consequence after it stays inside that scope or is offered as an instruction.    |
| TL;DR                                 | The last bullet is a conclusion: all three. A bullet shortened from the body keeps its condition.                                                  |
| Meta description                      | Scope and status. Two sentences have no room for the premise, so the claim is one the page establishes in its opening.                             |
| Text on an image, teaser card lines   | Scope and status. The premise sits in the block beside the picture; a dropped condition goes in the caption; an absence claim gets its date there. |
| A film scene paired with a real event | The sentence true of both the scene and the event is the shared premise. A theme the two have in common is not one.                                |
| FAQ answers                           | Because: the reason follows the plain answer. An answer with a second claim and no reason for it fails.                                            |
| Tables, Key Takeaways                 | The sentence after a table that draws its consequence takes all three. Rows and list items are exempt.                                             |
| Emails                                | The ask follows from a fact stated in the email, at that fact's strength.                                                                          |
| Captions                              | Exempt as conclusions. A caption may carry the condition or the date for the picture above it.                                                     |

## Worked example

From `/blog/visual-content-for-your-google-web-search`, a section where all three tests pass without the reader seeing any of them.

> Method: on November 16, 2026, I fetched pcdrama.com/blog/visual-content-for-your-google-web-search and read its head tags and JSON-LD. It nominated one picture three times [...]. The markup was right.
>
> The picture was not. It measured 640 by 522 pixels: [...] half the 1,200-pixel width Discover asks for [...]. Correct markup pointing at a small, square-ish file is the most common way a nomination loses without a warning, because no validator flags it. Check the file, not just the tags.

- **Because:** the instruction "check the file" is licensed by the sentence before it, and that sentence gives its own reason ("because no validator flags it").
- **Scope:** the finding is about one page, and says so. The general line it draws is an instruction the reader can test on their own page, not a prediction.
- **Status:** the premise is measured, with a method line and a date. "The most common way" is the one assumed clause in the passage, and the place a second reader would push.

The image for that section carries "Check the file, not just the tags." The premise is in the paragraph beside it, so the board needs nothing more.

## In a rechain

A rechain adds no facts, and the tests divide along that line.

- **Scope and status failures are joint edits.** Narrowing "a court will" to "the tribunal held", or moving a company's denial up into the paragraph that reports the claim, changes how firmly a sentence speaks and adds nothing. Make the edit and list it in the change summary.
- **A because failure is reported, not fixed.** If the reason is elsewhere in the article, move it; that is a joint. If the article does not carry it, say so ("section X concludes Y; no reason on the page") and leave the choice to the owner: supply the fact with its source, or drop the clause.

## The premise test

After the chain tests and the payoff test, on each closing sentence:

1. **Because what?** Say the licensing sentence aloud. Is it above the conclusion, or would any reader grant it?
2. **How much?** Does the conclusion cover more cases, or more of the future, than the premises do? Did a cut drop a condition?
3. **How sure?** What is the weakest premise (measured, sourced, disputed, assumed), and is the conclusion worded past it? Is a claim of absence dated?

These are readings, like the swap test. `php scripts/rechain-check.php before.html draft.html closes` lays out the last two sentences of each section for them, with the widening words marked `[[like this]]`; a mark is a prompt to look, not a fault, and the mode prints no verdict. Say in the report which closing sentence needed narrowing, or that none did.
