<?php

class MysqlConfig
{
    public static $SERVEUR;
    public static $BASE;
    public static $UTILISATEUR;
    public static $MOT_DE_PASSE;

    public static function init()
    {
        // Heroku JawsDB / ClearDB
        $dbUrl = getenv('JAWSDB_URL') ?: getenv('CLEARDB_DATABASE_URL');

        if ($dbUrl) {
            $parsed = parse_url($dbUrl);
            self::$SERVEUR      = $parsed['host'];
            self::$BASE         = ltrim($parsed['path'], '/');
            self::$UTILISATEUR  = $parsed['user'];
            self::$MOT_DE_PASSE = $parsed['pass'] ?? '';
        } else {
            // Local (WAMP)
            self::$SERVEUR      = 'localhost';
            self::$BASE         = 'dealmeida_zikboutik';
            self::$UTILISATEUR  = 'root';
            self::$MOT_DE_PASSE = '';
        }
    }
}

MysqlConfig::init();

?>
