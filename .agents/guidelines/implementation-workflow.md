## Ticket Implementation

When implementing an approved ticket:

- Follow the Matt Pocock skill sequence and use `tdd` at pre-agreed public seams.
- Use Laravel Boost for Laravel-specific decisions and documentation.
- Follow the approved ticket exactly; do not expand scope.
- Do not prefactor during the red-green loop. Review may propose necessary refactoring afterward.
- Run focused tests regularly and Laravel Pint after PHP changes.
- Run the full test suite automatically once at the end.
- Complete the teaching Code Ownership checkpoint before considering the ticket done.
- Run the two-axis `code-review` after implementation.
- Commit completed work to the current branch without requesting separate commit approval.
