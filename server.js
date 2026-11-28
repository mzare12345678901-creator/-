const express = require('express');
const path = require('path');
const app = express();
const PORT = process.env.PORT || 3000;

// سرو فایل‌های استاتیک از پوشه فعلی
app.use(express.static(__dirname));

app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});
