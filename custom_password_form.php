function custom_password_form( $output ) {
    global $post;
    $label = 'pwbox-' . ( empty( $post->ID ) ? rand() : $post->ID );
    $output = '<form action="' . esc_url( site_url( "wp-login.php?action=postpass", "login_post" ) ) . '" method="post" style="max-width:380px;margin:80px auto;padding:20px 30px;border:2px solid #384726;border-radius:10px;background-color:#f5f0e8;text-align:center;">
        
        <img src="https://208mountainmutts.com/wp-content/uploads/2026/04/cropped-PNG-Transparent-Background-scaled-e1776667439408.png" style="max-width:30%;margin-bottom:10px;" alt="Mountain Mutt Logo" />
        
        <h2 style="font-size:22px;margin:0 0 8px 0;color:#333;">Member Area</h2>
        <p style="font-size:14px;color:#555;line-height:1.5;margin:0 0 12px 0;">
            For <strong>Mountain Mutts</strong> members only. Enter your pack password to continue.
        </p>
        <input placeholder="Pack Password" name="post_password" id="' . $label . '" type="password" size="20" style="padding:8px 12px;width:100%;max-width:280px;display:block;margin:0 auto 10px auto;border:1px solid rgba(29,77,118,0.3);border-radius:5px;box-sizing:border-box;"/>
        <input type="submit" name="Submit" value="Enter" style="padding:10px 20px;width:100%;max-width:280px;background-color:#384726;color:#fff;border:2px solid #384726;border-radius:5px;cursor:pointer;display:block;margin:0 auto;margin-top:-20px"/>
        
        <p style="margin:12px 0 0 0;">
            <a href="' . esc_url( home_url('/') ) . '" style="font-size:13px;color:#1d4d76;text-decoration:none;">← Back to Home</a>
        </p>
        
    </form>';
    return $output;
}
add_filter( 'the_password_form', 'custom_password_form' );
