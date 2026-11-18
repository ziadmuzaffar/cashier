<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'business_name', 
    'logo', 
    'tax_number', 
    'tax_rate', 
    'currency', 
    'address', 
    'phone', 
    'footer_text',
    'printer_type',
    'printer_ip',
    'printer_port',
    'printer_paper_size',
    'scanner_active',
    'scanner_auto_add',
    'scanner_auto_focus'
])]
class Setting extends Model
{
    use HasFactory;
}
