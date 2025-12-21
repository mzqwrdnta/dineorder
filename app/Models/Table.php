<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'qr_code',
        'status',
        'capacity',
        'location',
        'is_active',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $appends = ['qr_code_url', 'order_url'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function activeOrder()
    {
        return $this->hasOne(Order::class)->whereNotIn('status', ['completed', 'cancelled'])->latest();
    }

    public function getQrCodeUrlAttribute()
    {
        if ($this->qr_code) {
            return asset('storage/' . $this->qr_code);
        }
        return null;
    }

    public function getOrderUrlAttribute()
    {
        return url('/order/' . $this->table_number);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function generateQrCode()
    {
        $url = $this->order_url;
        $filename = 'qrcodes/table-' . $this->table_number . '.png';

        // Use Google Charts API to generate QR code
        $googleChartUrl = 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=' . urlencode($url) . '&choe=UTF-8';

        // Download and save the QR code
        $qrCodeContent = file_get_contents($googleChartUrl);

        if ($qrCodeContent !== false) {
            Storage::disk('public')->put($filename, $qrCodeContent);
            $this->update(['qr_code' => $filename]);
            return $filename;
        }

        return null;
    }
}
