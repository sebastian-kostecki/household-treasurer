// Named waits for what takes real time, not animation time. The assertion
// timeout stays at Playwright's default 5 s (ADR-0115); a wait that needs more
// says why by using one of these.

// An assertion that waits for the server: a write and the page reload after it,
// or an import preview. On a loaded machine this passes 5 s (7.5 s seen in the
// 20-round trial of S-60).
export const SERVER_RESPONSE_TIMEOUT = 10_000;

// A toast leaves on its own after vue-sonner's 4 s plus 200 ms, which leaves
// too little of the default 5 s.
export const TOAST_GONE_TIMEOUT = 10_000;
