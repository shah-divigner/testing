<?php
/**
 * Plugin Name: Safety Quick Exit
 * Description: Prevents the site from appearing in browser history and provides
 *              a quick-exit button for visitor safety. Designed for domestic
 *              violence / victim services websites.
 * Version: 1.0.0
 * Author: Center for Safety & Change
 */

if (!defined('ABSPATH')) {
    // If not running as a WP plugin, this file can still be included directly.
    // Just call safety_exit_render_scripts() in your template.
}

/**
 * Enqueue the safety exit script in WordPress.
 */
function safety_exit_enqueue_scripts() {
    wp_enqueue_script(
        'safety-exit',
        plugin_dir_url(__FILE__) . 'safety-exit.js',
        array(),
        '1.0.0',
        false // Load in <head> so history is replaced ASAP
    );
}
add_action('wp_enqueue_scripts', 'safety_exit_enqueue_scripts');

/**
 * Add the safety exit bar to the site header.
 * This renders the yellow alert banner with the "CLICK HERE" button.
 */
function safety_exit_render_bar() {
    ?>
    <div id="safety-exit-bar" style="
        background-color: #f5a623;
        color: #000;
        text-align: center;
        padding: 8px 15px;
        font-size: 14px;
        font-weight: 500;
        position: relative;
        z-index: 99999;
    ">
        SAFETY ALERT: There is always a computer trail, but to leave this site quickly
        <a href="https://www.google.com"
           id="quick-exit"
           data-safety-exit="true"
           onclick="safetyQuickExit(); return false;"
           style="
               color: #000;
               font-weight: bold;
               text-decoration: underline;
               cursor: pointer;
               margin-left: 4px;
           ">CLICK HERE</a>.
    </div>
    <?php
}
add_action('wp_body_open', 'safety_exit_render_bar');

/**
 * Alternative: Output inline script in <head> for maximum compatibility.
 * Use this if you cannot load external JS files.
 */
function safety_exit_inline_script() {
    ?>
    <script>
    (function(){
        'use strict';
        var SAFE_URL='https://www.google.com';
        var SAFE_URL_ALT='https://www.weather.com';

        // Replace history entry so this page won't show in back button
        if(window.history&&window.history.replaceState){
            window.history.replaceState(null,'',window.location.href);
        }

        // Neutral page title for history/tab display
        var originalTitle=document.title;
        document.title='Google';

        function quickExit(){
            // Open a decoy tab and redirect current page
            window.open(SAFE_URL_ALT,'_blank');
            window.location.replace(SAFE_URL);
        }
        window.safetyQuickExit=quickExit;

        // Escape key triggers exit
        document.addEventListener('keydown',function(e){
            if(e.key==='Escape'||e.keyCode===27){quickExit();}
        });

        // Bind to any "CLICK HERE" element once DOM is ready
        function bind(){
            var links=document.querySelectorAll('a,button,span');
            for(var i=0;i<links.length;i++){
                if(links[i].textContent.trim().toUpperCase().indexOf('CLICK HERE')!==-1){
                    links[i].addEventListener('click',function(e){
                        e.preventDefault();
                        quickExit();
                    });
                    break;
                }
            }
            var el=document.querySelector('#quick-exit,[data-safety-exit]');
            if(el){
                el.addEventListener('click',function(e){
                    e.preventDefault();
                    quickExit();
                });
            }
        }
        if(document.readyState==='loading'){
            document.addEventListener('DOMContentLoaded',bind);
        }else{bind();}
    })();
    </script>
    <?php
}
add_action('wp_head', 'safety_exit_inline_script', 1);
