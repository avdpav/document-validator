## Design reasoning

Validator is split in 2 main parts: a generic `Validator` module and domain
specific `DocumentValidator` which makes use of the `Validator` constraints.
The reason I did it like that is to be able to extend the same validation
implementation to other parts of the system if necessary with minimum effort.

Currently to configure and perform validation there are 2 parts:
- `ConstraintInterface`
- `ValidatorInterface`

Even though there are 2 interfaces all constraint implementations currently
act as their own validators. I started off with seprate implementations at
first but soon realized that for the current requirements it simply generates
extra code and complexity with no added value. Still decided to keep both
interfaces so it's easy to separate the two in the future if there's a need.

As for how the constraints are assigned to the tenant it was done this way
for simplicity reasons. And if we were to store those rules somewhere in the
database and make them configurable through admin I would probably implement
a custom JSON normalizer and denormalizer for the rules and keep the configurations
in a JSON column either on the tenant's table itself or, in case we want to reuse
the same configurations for multiple tenants, we could have a dedicated table
for those. Still the model can remain the same since it's only a question of
model hydration when loading from the database and that can be easily manipulated.
