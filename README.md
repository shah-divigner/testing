# Safety Quick Exit - Browser History Prevention & Quick Exit Button

A security/safety feature for the [Center for Safety & Change](https://www.centerforsafetyandchange.org/) website that protects visitors by:

1. **Preventing the site from appearing in browser history** - Uses `history.replaceState()` and title manipulation so the page won't show up as a recognizable entry.
2. **Quick Exit button ("CLICK HERE")** - Immediately navigates the visitor away from the site to Google, and opens a second neutral tab (weather.com) to obscure what was being viewed.
3. **Escape key shortcut** - Pressing `Esc` triggers the same quick exit behavior.

## How It Works

- `history.replaceState()` prevents a new history entry from being created for this page
- The page title is changed to "Google" so even if the URL appears in history, the title looks innocuous
- The exit function uses `window.location.replace()` (not `window.location.href`) which **replaces** the current history entry rather than adding a new one — the back button won't return to this site
- `sessionStorage.clear()` removes any session data

## Integration Options

### Option 1: Inline HTML Snippet (Simplest)

Copy the contents of `safety-exit-snippet.html` and paste it into your site's `<head>` section or just before `</body>`. This works with any website regardless of platform.

```html
<!-- In your site's <head> or before </body> -->
<script src="safety-exit.js"></script>
```

Or paste the inline `<script>` block from `safety-exit-snippet.html` directly.

### Option 2: WordPress Plugin

1. Upload `safety-exit-plugin.php` and `safety-exit.js` to `/wp-content/plugins/safety-exit/`
2. Activate the plugin in WordPress Admin → Plugins
3. The plugin automatically:
   - Injects the safety script into every page
   - Renders the yellow safety alert bar (if you want to use the built-in one)

### Option 3: External JavaScript File

Include `safety-exit.js` in your site's header:

```html
<script src="/path/to/safety-exit.js"></script>
```

### For the Existing Safety Alert Bar

If your site already has the yellow alert bar with "CLICK HERE" text, the script will automatically detect and bind to it. No HTML changes needed — it searches for any link/button containing "CLICK HERE" and attaches the exit handler.

If you want to explicitly mark an element as the exit trigger, add this attribute:

```html
<a href="https://www.google.com" data-safety-exit="true">CLICK HERE</a>
```

## Important Security Notes

- **This cannot fully erase browser history** — JavaScript cannot delete existing history entries due to browser security policies. It can only prevent *new* entries and disguise titles.
- **For complete safety**, visitors should also use private/incognito browsing mode. Consider adding a note about this on your site.
- **The Escape key** provides an additional panic-button mechanism for users who need to exit quickly.
- **Pop-up blockers** may prevent the secondary tab from opening, but the primary redirect will still work.

## Browser Compatibility

Works in all modern browsers (Chrome, Firefox, Safari, Edge) and IE11+.
