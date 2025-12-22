<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frontpage extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'ppdb_button_text',
        'ppdb_button_url',
        'login_button_text',
        'login_button_url',
        'about_title',
        'about_content',
        'show_program_section',
        'show_unit_section',
        'show_app_section',
        'show_gallery_section',
        'show_testimoni_section',
        'show_video_section',
        'video_title',
        'video_url',
        'seo_title',
        'seo_description',
        'seo_og_image',
        'show_whatsapp_chat',
        'whatsapp_chat_number',
        'whatsapp_chat_text',
    ];

    protected $casts = [
        'show_program_section'   => 'boolean',
        'show_unit_section'      => 'boolean',
        'show_app_section'       => 'boolean',
        'show_gallery_section'   => 'boolean',
        'show_testimoni_section' => 'boolean',
        'show_video_section'     => 'boolean',
        'show_whatsapp_chat'     => 'boolean',
    ];
}
