# Research: Parents in the immediate family

## D1. List parents, rather than only fix the empty diagram

**Decision**: add a Parents list.
**Rationale**: the defect is that a recorded parent is absent from the block. Making only the diagram aware of the parent would leave the block unable to show a parent once it also holds a child or a partner, which is the same defect one case later. The family tree already lists parents, so the product already treats them as immediate.
**Rejected**: a parent drawn in the diagram's top slot (works for one parent, not two). A note under the empty diagram (hides the person).

## D2. Spec 030 is amended, not worked around

**Decision**: change its "one way only" rule and SC-007 for parents.
**Rationale**: that rule was written to keep the block short. It did not foresee a block that reads as empty while a parent is recorded. Siblings, a partner's children and invented types stay out.

## D3. Reuse `parentsOf`

**Decision**: call the existing scope from the view model.
**Rationale**: it is the inverse of `childrenOf` and reads by the same rules. The family tree block uses it, so the two screens cannot disagree about who a parent is.

## D4. The refusal of a second parent is left alone

**Decision**: no change to the duplicate check.
**Rationale**: it is correct. Once the parent shows, the reader is no longer led to it.

## D5. Partial status

**Decision**: no special case.
**Rationale**: the same empty block appears for a full contact with only a parent. `rows()` already names a partial person without a link.
