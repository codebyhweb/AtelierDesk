<?php

namespace core;

class EmailTemplate
{
    public static function loadView(string $view, array $params = []): string
    {
        extract($params);
        ob_start();
        $viewFile = \core\Application::$ROOT_DIR . "/app/views/emails/$view.php";
        if (file_exists($viewFile)) {
            include $viewFile;
        }
        return ob_get_clean() ?: '';
    }

    public static function render($title, $content, $actionText = '', $actionUrl = '')
    {
        $buttonHtml = '';
        if ($actionText && $actionUrl) {
            $buttonHtml = <<<HTML
            <div style="margin-top: 8px; margin-bottom: 8px;">
                <a href="{$actionUrl}" style="display: inline-block; background: #0E7A66; color: #ffffff; font-family: 'Space Grotesk', system-ui, sans-serif; font-weight: 600; font-size: 14px; padding: 13px 26px; border-radius: 10px; text-decoration: none;">{$actionText}</a>
            </div>
HTML;
        }

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{$title}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Space+Grotesk:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style type="text/css">
        body { width: 100% !important; height: 100% !important; padding: 0 !important; margin: 0 !important; background-color: #EFEBE4; font-family: 'Manrope', system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
        .content-table { max-width: 600px !important; margin: 0 auto; }
        @media screen and (max-width: 600px) {
            body { background-color: #ffffff !important; }
            table[bgcolor="#EFEBE4"] { background-color: #ffffff !important; }
            .wrapper-table { padding: 0 !important; }
            .main-container { border-radius: 0 !important; border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <table border="0" cellpadding="0" cellspacing="0" width="100%" bgcolor="#EFEBE4">
        <tr>
            <td align="center" class="wrapper-table" style="padding: 40px 20px;">
                
                <!-- Main Container -->
                <div class="main-container" style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #E9E5DF; border-radius: 14px; overflow: hidden; box-shadow: rgba(28, 26, 34, 0.3) 0px 12px 30px -18px; text-align: left;">
                    
                    <!-- Header -->
                    <div style="background: #1C1A22; padding: 26px 32px;">
                        <table border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td valign="middle" style="padding-right: 10px;">
                                    <div style="width: 30px; height: 30px; border-radius: 9px; background: linear-gradient(140deg, #0E7A66, #0A5647); text-align: center; line-height: 30px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="18" height="18" fill="none" style="vertical-align: middle; display: inline-block;"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="4" fill="#fff"></circle><circle cx="11" cy="37" r="3" fill="#fff"></circle></svg>
                                    </div>
                                </td>
                                <td valign="middle">
                                    <span style="font-family: 'Space Grotesk', system-ui, sans-serif; font-weight: 600; font-size: 16px; color: #FAF8F5;">AtelierDesk</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <!-- Body Content -->
                    <div style="padding: 36px 32px;">
                        <h2 style="font-family: 'Instrument Serif', serif; font-weight: 400; font-size: 30px; margin: 0 0 14px 0; color: #1C1A22; line-height: 1.15;">{$title}</h2>
                        
                        <div style="margin: 0 0 24px 0; font-size: 15px; color: #3A3740; line-height: 1.7; font-family: 'Manrope', system-ui, sans-serif;">
                            {$content}
                        </div>
                        
                        {$buttonHtml}
                        
                        <p style="margin: 26px 0 0 0; font-size: 13px; color: #6B6672; line-height: 1.6; font-family: 'Manrope', system-ui, sans-serif;">
                            Need a hand? Just reply to this email — a real person answers.
                        </p>
                    </div>
                    
                    <!-- Footer -->
                    <div style="border-top: 1px solid #F0ECE5; padding: 20px 32px; font-family: 'Space Grotesk', system-ui, sans-serif; font-size: 11px; color: #9A94A0; background: #ffffff;">
                        AtelierDesk · Run your fashion business smarter · Lagos, Nigeria<br>
                        You're receiving this because you created a AtelierDesk account.
                    </div>
                    
                </div>
                
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }
}
