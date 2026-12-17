<?php
// alki sheraz
// 84235026 
// same footer accross all pages
?>

<footer>
	<h1 style="color: FireBrick; font-size: 14pt; border-bottom: 1px solid #C0C0C0; padding-bottom: 5px;">
      Niagara Fresh Sweets Company Info
    </h1>
    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px;">
      
      <!-- Column 1: Store time stuff -->
      <div>
        <span style="color: FireBrick;">Store hours:</span><br>
        Monday - Saturday: 9:00 AM - 6:00 PM<br>
        Sunday: 10:00 AM - 4:00 PM
      </div>

      <!-- Column 2: Physical Location Location -->
      <div>
        <span style="color: FireBrick;">Bakery Address:</span><br>
        1812 Sweet Lane,<br>
        Niagara-on-the-Lake, ON, L0S 1J0
      </div>

      <!-- Column 3: Assignment Legal Disclaimers -->
      <div>
        <span style="color: FireBrick;">Legal and Source Credits:</span><br>
        2026 Niagara Fresh Sweets. All Rights Reserved.<br>
        All media assets sourced open-source via public domains.<br>
		Images from google and fonts from googlefonts, company name after Niagara Food Comapny<br>
		code for wishlist, admin page and help with htaccess from yt videos and some sites <br>
        
      </div>
    </div>
	</footer>
<script> const LOGGED_IN = <?= json_encode($user !== null) ?>;</script>
<script src ="prodscript.js">
</script>
</body>
</html>
