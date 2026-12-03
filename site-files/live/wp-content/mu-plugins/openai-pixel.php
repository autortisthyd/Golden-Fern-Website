<?php
/* OpenAI pixel M2phytZfoJ6Ru84AuLr5oo - added by SEO team CS-2026-11-19-01 */
add_action( 'wp_head', function () {
	if ( is_admin() ) { return; }
	echo '<script>!function(w,d,s,u){if(w.oaiq)return;var q=function(){q.q.push(arguments)};q.q=[];w.oaiq=q;var j=d.createElement(s);j.async=1;j.src=u;var f=d.getElementsByTagName(s)[0];f.parentNode.insertBefore(j,f)}(window,document,"script","https://bzrcdn.openai.com/sdk/oaiq.min.js");oaiq("init",{pixelId:"M2phytZfoJ6Ru84AuLr5oo",debug:true});</script>' . "
";
}, 1 );
