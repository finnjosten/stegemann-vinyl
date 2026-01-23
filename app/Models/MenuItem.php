<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItem extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'menu_id',
        'parent_id',
        'page_id',
        'title',
        'url',
        'order',
        'visibility',
        'admin_only'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function page()
    {
        return $this->belongsTo(Page::class)->select(['id', 'title', 'slug']);
    }

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order');
    }

    public function shouldDisplay()
    {
        if ($this->admin_only && !vlxCheckPermission('menu.admin')) {
            return false;
        }

        switch ($this->visibility) {
            case 'guest':
                return !Auth::check();
            case 'auth':
                return Auth::check();
            default:
                return true;
        }
    }

    public function url() {

        if (!$this->url) {
            $url = $this->page->slug;
        } else if (str_starts_with($this->url, '#')) {
            $url = $this->url;
        } else if (!str_starts_with($this->url, 'http')) {
            $url = $this->url;

            if (str_starts_with($url, '/')) {
                $url = substr($url, 1);
            }

            $host = config('app.url');
            $url = $host . '/' . $url;

        } else {
            $url = $this->url;
        }

        if (str_contains($url, '{none}')) {
            $url = str_replace('{none}', '', $url);

            if (!str_starts_with($url, '/')) {
                $url = '/' . $url;
            }
        }

        return $url;
    }
}
