# MCP tools

Each tool uses `MirrorsAnApiCapability`, names the API route it mirrors and holds no rule (`.claude/rules/mcp.md`). MCP sends no files: a tool cannot set a photo, and `remove_photo` is accepted. An admin tool answers "That testimonial does not exist." to anybody else, and is not even listed to them.

| Tool | Mirrors | Registered for |
| --- | --- | --- |
| `GetTestimonial` | `GET testimonial` | every user |
| `SubmitTestimonial` | `POST testimonial` (without a photo) | every user |
| `ReviseTestimonial` | `POST testimonial/revisions` (without a photo) | every user |
| `WithdrawTestimonial` | `DELETE testimonial` | every user |
| `ListTestimonialQueue` | `GET admin/testimonials` | administrator with the `administration` scope |
| `GetTestimonialForReview` | `GET admin/testimonials/{testimonial}` | same |
| `ApproveTestimonial` | `POST admin/testimonials/{testimonial}/approval` | same |
| `RejectTestimonial` | `POST admin/testimonials/{testimonial}/rejection` | same |
| `PublishTestimonial` | `POST admin/testimonials/{testimonial}/publication` with `version` | same |
| `ConfirmTestimonialRemoval` | `DELETE admin/testimonials/{testimonial}` | same |

`shouldRegister()` on the four user tools is also false while the setting is off and the user has no testimonial, so a switched off instance lists none of them. Each tool is added to `MonicaServer::$tools`; `McpCatalogueTest` proves every tool names a registered route.
