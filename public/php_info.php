<?php
echo "PHP Version: " . phpversion() . "<br>\n";
echo "OCI8 Extension: " . (extension_loaded('oci8') ? 'YES' : 'NO') . "<br>\n";
echo "Available Extensions: " . implode(', ', get_loaded_extensions()) . "<br>\n";

if (defined('OCI_CRED_EXT')) {
    echo "OCI_CRED_EXT is defined<br>\n";
} else {
    echo "OCI_CRED_EXT is NOT defined<br>\n";
}
?>
<?php phpinfo(); ?>
