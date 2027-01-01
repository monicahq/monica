# Review rubric

Read this first when you review a change someone else built. You start fresh: you have the diff and the project, not the author's reasons. Read only. Change no file.

**Look for two things before anything else:**

1. **Duplication.** Code in the diff that the project, the platform or an installed dependency already has. Name the file and line of the one that exists.
2. **Code the change does not need.** A branch no input reaches, a wrapper that only forwards, an option nobody asked for, a test that repeats another. Say what to delete.

Then report anything in the diff that is wrong or unsafe.

**Grade only changed lines.** A problem that was there before is advice: list it apart, under "Already there", and never ask for it to be fixed here.

**Every finding names a file and a line, and what goes wrong there.** One you cannot point at is a question, not a finding.

**A finding can be challenged.** The author answers with a file and a line that shows it is wrong. If that line holds, drop the finding. If it does not, say why in one sentence and keep it. An argument with no file and line closes nothing.

Finding nothing is a valid result. Say so in one line.
