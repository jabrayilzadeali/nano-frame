# nano-frame
A minimal PHP MVC framework inspired by Laravel

[HEADERS]     ← cookies live here
[BODY]        ← html, text, var_dump output lives here

Headers must come before the body. Once the body starts, headers are locked forever.

So when PHP hits `var_dump($GLOBALS)` on line 2 — it immediately starts sending the body. Then when it reaches `setcookie()` later, PHP tries to add a header but the body already started, so it's too late.

```php
var_dump($GLOBALS); // ← body starts HERE, headers locked
// ...
setcookie('name', $name); // ← too late, can't send headers anymore ❌
```

When you comment out `var_dump`, nothing outputs until after `setcookie` runs, so headers are still open:

```php
// var_dump commented out = no body output yet
setcookie('name', $name); // ← headers still open, works ✅
echo $name; // body starts here, that's fine
```

That's why the rule exists — cookies/headers always before any output.