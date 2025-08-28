<?php

class ImageHelper 
{
    /**
     * Get full image URL
     * Xử lý URL hình ảnh - nếu là URL đầy đủ thì dùng luôn, 
     * nếu là relative path thì thêm base_url/images/
     */
    public static function getImageUrl($imagePath, $config) 
    {
        if (empty($imagePath)) {
            return $config['base_url'] . '/images/no-image.svg';
        }
        
        // Nếu đã là URL đầy đủ (bắt đầu với http:// hoặc https://)
        if (preg_match('/^https?:\/\//', $imagePath)) {
            return $imagePath;
        }
        
        // Nếu là relative path thì thêm base_url/images/
        return $config['base_url'] . '/images/' . ltrim($imagePath, '/');
    }
    
    /**
     * Get fallback image URL for error cases
     */
    public static function getFallbackUrl($config) 
    {
        return $config['base_url'] . '/images/no-image.svg';
    }
}
