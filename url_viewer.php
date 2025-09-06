<?php
// اگر پارامتر url ارسال شده بود
if (isset($_GET['url'])) {
    $url = $_GET['url'];
    // فیلتر ساده برای جلوگیری از اجرای کدهای مخرب
    if (filter_var($url, FILTER_VALIDATE_URL)) {
        // دریافت محتوای صفحه
        $content = @file_get_contents($url);
        if ($content !== false) {
            // نمایش محتوا با حفظ ساختار HTML
            header('Content-Type: text/html; charset=utf-8');
            echo $content;
        } else {
            echo "خطا در دریافت محتوا از این آدرس.";
        }
    } else {
        echo "آدرس وارد شده معتبر نیست.";
    }
} else {
?>
    <form method="get">
        <label for="url">آدرس سایت را وارد کنید:</label>
        <input type="text" id="url" name="url" style="width: 300px;" placeholder="https://example.com">
        <button type="submit">نمایش محتوا</button>
    </form>
<?php
}
?>