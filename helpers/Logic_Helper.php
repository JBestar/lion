<?php
	
	  //자료기지 접속
	function connectDb($arrConfig){

	    $strDbHost="";
	    if(array_key_exists('db_host', $arrConfig)){
	        $strDbHost=$arrConfig['db_host'];
	    }
	      
	    $strDbUser="";
	    if(array_key_exists('db_user', $arrConfig)){
	        $strDbUser=$arrConfig['db_user'];
	    }
	      
	    $strDbPwd="";
	    if(array_key_exists('db_pwd', $arrConfig)){
	        $strDbPwd=$arrConfig['db_pwd'];
	    }

	    $strDbName="";
	    if(array_key_exists('db_name', $arrConfig)){
	        $strDbName=$arrConfig['db_name'];
	    }

	    $dbConn= new mysqli($strDbHost, $strDbUser, $strDbPwd, $strDbName);
	    
	    return $dbConn;
	}

	// 연결이 살아 있으면 true. 미접속이거나 끊겼으면 false.
	function dbIsConnected($dbConn){
		if (!($dbConn instanceof mysqli)) {
			return false;
		}
		try {
			return @$dbConn->ping() ? true : false;
		} catch (Exception $e) {
			return false;
		}
	}

	function dbConnErrorText($dbConn){
		if (!($dbConn instanceof mysqli)) {
			return 'no connection';
		}
		$parts = array();
		$connectErrno = (int) $dbConn->connect_errno;
		if ($connectErrno !== 0) {
			$parts[] = 'connect_errno='.$connectErrno;
		}
		$connectError = isset($dbConn->connect_error) ? str_replace(array("\r", "\n"), ' ', (string) $dbConn->connect_error) : '';
		if ($connectError !== '') {
			$parts[] = 'connect_error='.$connectError;
		}
		$errno = (int) $dbConn->errno;
		if ($errno !== 0) {
			$parts[] = 'errno='.$errno;
		}
		$error = isset($dbConn->error) ? str_replace(array("\r", "\n"), ' ', (string) $dbConn->error) : '';
		if ($error !== '') {
			$parts[] = 'error='.$error;
		}
		if (count($parts) === 0) {
			return 'ping failed';
		}
		return implode(' ', $parts);
	}
	
?>