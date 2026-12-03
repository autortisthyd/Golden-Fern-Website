<?php
/**
 * Plugin Name: Golden Fern - OpenAI ads pixel
 * Description: OpenAI (ChatGPT ads) pixel in <head> on every front-end page. Added by CS-2026-11-17-01.
 */
add_action( 'wp_head', static function () {
	?>
<script>!function(w,d,s,u){if(w.oaiq)return;var q=function(){q.q.push(arguments)};q.q=[];w.oaiq=q;var j=d.createElement(s);j.async=1;j.src=u;var f=d.getElementsByTagName(s)[0];f.parentNode.insertBefore(j,f)}(window,document,"script","https://bzrcdn.openai.com/sdk/oaiq.min.js");oaiq("init",{pixelId:"M2phytZfoJ6Ru84AuLr5oo",debug:false});</script>
	<?php
}, 1 );
