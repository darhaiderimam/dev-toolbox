<section class="card">
    <h1>Markdown converter</h1>
    <p class="muted">Supports headings, lists, bold/italic, links, code and blockquotes. Output is HTML-escaped then lightly formatted.</p>
    <form method="post" action="/markdown">
        <div class="grid two">
            <div class="field">
                <label for="markdown">Markdown</label>
                <textarea id="markdown" name="markdown"><?= htmlspecialchars($source, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div>
                <label>Preview</label>
                <div class="preview"><?= $html ?></div>
            </div>
        </div>
        <button class="btn" type="submit">Convert</button>
    </form>
</section>
