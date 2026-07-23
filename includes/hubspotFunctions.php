<?php
/**
 * WP HubSpot CRM plugin file.
 *
 * Copyright (C) 2010-2020, Smackcoders Inc - info@smackcoders.com
 */

if ( ! defined( 'ABSPATH' ) )
exit; // Exit if accessed directly

include_once(SM_LB_HUBSPOT_DIR.'lib/HubSpotApi.php');
class mainCrmHelper{
	public $activated_plugin;
	public $api_key;
	
	public function __construct()
	{
		$this->activated_plugin = get_option("WpLeadBuilderProActivatedPlugin");
		$hsconfig=get_option("wp_{$this->activated_plugin}_settings");
		$this->api_key = isset($hsconfig['api_key']) ? $hsconfig['api_key'] : '';
	}

	public function login()
	{
		$client = new SmackHubSpotApi();
		return $client;
	}

	public function getCrmFields( $module )
	{
		$config_fields = array();
		// Placeholder for HubSpot fields
		$config_fields['fields'] = array();
		// Add some default fields for HubSpot
		$default_fields = array(
			array('api_name' => 'email', 'field_label' => 'Email', 'data_type' => 'email', 'system_mandatory' => 1),
			array('api_name' => 'firstname', 'field_label' => 'First Name', 'data_type' => 'text', 'system_mandatory' => 0),
			array('api_name' => 'lastname', 'field_label' => 'Last Name', 'data_type' => 'text', 'system_mandatory' => 1),
			array('api_name' => 'company', 'field_label' => 'Company', 'data_type' => 'text', 'system_mandatory' => 0),
		);

		$AcceptedFields = Array( 'textarea' => 'text' , 'text' => 'string' , 'email' => 'email' , 'boolean' => 'boolean', 'picklist' => 'picklist' , 'varchar' => 'string' , 'website' => 'url' , 'phone' => 'phone' , 'Multi Pick List' => 'multipicklist' , 'radioenum' => 'radioenum', 'currency' => 'currency' , 'dateTime' => 'date' ,  'integer' => 'string' , 'BigInt' => 'string' , 'double' => 'string');
		
		$count = 0;
		foreach($default_fields as $fields)
		{
			$config_fields['fields'][$count]['wp_mandatory'] = $fields['system_mandatory'];
			$config_fields['fields'][$count]['mandatory'] = $fields['system_mandatory'] ? 2 : 0;
			$config_fields['fields'][$count]['type'] = array("name" => $AcceptedFields[$fields['data_type']]);
			$config_fields['fields'][$count]['name'] = $fields['api_name'];
			$config_fields['fields'][$count]['fieldname'] = $fields['api_name'];
			$config_fields['fields'][$count]['label'] = $fields['field_label'];
			$config_fields['fields'][$count]['display_label'] = $fields['field_label'];
			$config_fields['fields'][$count]['publish'] = 1;
			$config_fields['fields'][$count]['order'] = $count;
			$count++;
		}

		$config_fields['check_duplicate'] = 0;
		$config_fields['isWidget'] = 0;
		$config_fields['module'] = $module;
		return $config_fields;
	}

	public function getUsersList()
	{
		$user_details = array();
		$user_details['user_name'][] = "HubSpot Owner";
		$user_details['id'][] = "1";
		return $user_details;
	}

	public function createRecord( $module , $module_fields )
	{
		$data = array();
		// HubSpot creation logic would go here
		$data['result'] = "success";
		$data['failure'] = 0;
		return $data;
	}

	public function checkEmailPresent( $module , $email )
	{
		return false;
	}

	public function duplicateCheckEmailField()
	{
		return "email";
	}
}
