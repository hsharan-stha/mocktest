from pathlib import Path

src = Path("/Users/hsharan/projects/mocktest/resources/views/reader-nat.blade.php").read_text()
start = src.index("<style>")
end = src.index("</style>") + len("</style>")
style = src[start:end]
svg = (
    "data:image/svg+xml,"
    "%3Csvg xmlns='http://www.w3.org/2000/svg' width='1200' height='800'%3E"
    "%3Crect width='1200' height='800' fill='%230066cc'/%3E"
    "%3Ctext x='60' y='420' fill='white' font-size='64'%3ELarge question image%3C/text%3E"
    "%3C/svg%3E"
)
html = f"""<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
{style}
</head>
<body>
    <div id="imageDialog" class="image-dialog" role="dialog" aria-modal="true" aria-label="Large image view">
        <button type="button" class="image-dialog-close" id="imageDialogClose" aria-label="Close image">&times;</button>
        <img id="imageDialogImg" alt="Large question image">
    </div>
    <div class="exam-layout" id="examLayout">
        <div class="exam-sidebar">
            <div class="sidebar-header">
                <div class="sidebar-title">Question Types</div>
                <div class="sidebar-timer">Time Left: 20:00</div>
            </div>
            <div class="question-type-tabs">
                <button class="type-tab active"><div>Listening</div><span class="type-tab-count">24</span></button>
                <button class="type-tab"><div>Reading</div><span class="type-tab-count">24</span></button>
            </div>
        </div>
        <div class="exam-main">
            <div class="exam-header">
                <div class="exam-header-content">
                    <div class="exam-title">NAT Test - Exam</div>
                    <div class="timer-display">Time Left: 20:00</div>
                </div>
            </div>
            <div class="exam-container">
                <div id="quiz">
                    <div class="question-container quiz-question">
                        <div class="question-item">
                            <div class="question-number">Question 1</div>
                            <div class="question-text">Look at the image and choose the answer.</div>
                            <div class="question-media">
                                <div class="question-image-container">
                                    <img class="question-image" src="{svg}" alt="Question Image">
                                </div>
                            </div>
                            <div class="options-container">
                                <div class="option-item" data-value="1"><span class="option-label">A.</span><span class="option-text">にもつを とります</span></div>
                                <div class="option-item" data-value="2"><span class="option-label">B.</span><span class="option-text">へやで やすみます</span></div>
                                <div class="option-item" data-value="3"><span class="option-label">C.</span><span class="option-text">みせで かいものします</span></div>
                                <div class="option-item" data-value="4"><span class="option-label">D.</span><span class="option-text">ばんごはんを たべます</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="navigation-section">
                    <button class="nav-button btn-previous">Previous</button>
                    <div id="question-indicator">Question 1 of 24</div>
                    <button class="nav-button btn-next">Next</button>
                </div>
            </div>
        </div>
    </div>
<script>
document.querySelectorAll('.option-item').forEach(item => {{
  item.addEventListener('click', function(e) {{
    if (e.target.closest('img')) return;
    document.querySelectorAll('.option-item').forEach(o => o.classList.remove('selected'));
    item.classList.add('selected');
  }});
}});
const imageDialog = document.getElementById('imageDialog');
const imageDialogImg = document.getElementById('imageDialogImg');
function openImageDialog(src, alt) {{
  imageDialogImg.src = src;
  imageDialogImg.alt = alt || 'Large image';
  imageDialog.classList.add('open');
}}
function closeImageDialog() {{
  imageDialog.classList.remove('open');
  imageDialogImg.removeAttribute('src');
}}
document.addEventListener('click', function(e) {{
  const img = e.target.closest('img');
  if (!img || img.id === 'imageDialogImg') return;
  if (!img.closest('.question-container, .question-text, .option-text, .answer-value, #result')) return;
  e.preventDefault();
  e.stopPropagation();
  openImageDialog(img.currentSrc || img.src, img.alt);
}});
document.getElementById('imageDialogClose').addEventListener('click', closeImageDialog);
imageDialog.addEventListener('click', function(e) {{
  if (e.target === imageDialog) closeImageDialog();
}});
document.addEventListener('keydown', function(e) {{
  if (e.key === 'Escape') closeImageDialog();
}});
window.__wrapCheck = function() {{
  return [...document.querySelectorAll('.option-text')].map(el => {{
    const style = getComputedStyle(el);
    const range = document.createRange();
    range.selectNodeContents(el);
    const rects = [...range.getClientRects()];
    const lines = [];
    rects.forEach(r => {{
      const top = Math.round(r.top);
      if (!lines.length || Math.abs(lines[lines.length - 1].top - top) > 4) {{
        lines.push({{ top, text: '' }});
      }}
    }});
    return {{
      text: el.textContent,
      wordBreak: style.wordBreak,
      overflowWrap: style.overflowWrap,
      clientWidth: el.clientWidth,
      scrollWidth: el.scrollWidth,
      height: el.clientHeight,
      lineCount: lines.length
    }};
  }});
}};
</script>
</body>
</html>
"""
out = Path("/Users/hsharan/projects/mocktest/storage/framework/reader-preview.html")
out.write_text(html)
print(out)
