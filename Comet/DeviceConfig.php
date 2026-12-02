<?php

/**
 * Copyright (c) 2018-2026 Comet Licensing Ltd.
 * Please see the LICENSE file for usage information.
 *
 * SPDX-License-Identifier: MIT
 */

namespace Comet;

class DeviceConfig {

	/**
	 * @var string
	 */
	public $FriendlyName = "";

	/**
	 * Unix timestamp in seconds
	 *
	 * @var int
	 */
	public $RegistrationTime = 0;

	/**
	 * The operating system that the device uses.
	 *
	 * @var \Comet\OSInfo
	 */
	public $PlatformVersion = null;

	/**
	 * Minimal information about the device's private Protected Items, so that other devices can safely
	 * run retention passes on a shared Storage Vault.
	 *
	 * @var array<string, \Comet\SourceBasicInfo>
	 */
	public $Sources = [];

	/**
	 * The device's reported timezone in IANA format.
	 *
	 * @var string
	 */
	public $DeviceTimezone = "";

	/**
	 * @var string
	 * This field is available in Comet 23.6.0 and later.
	 */
	public $ClientVersion = "";

	/**
	 * @var string
	 * This field is available in Comet 23.9.8 and later.
	 */
	public $SyncroUUID = "";

	/**
	 * @var int
	 * This field is available in Comet 26.2.4 and later.
	 */
	public $NinjaOneNodeId = 0;

	/**
	 * Default disabled. If set, Linux devices do not perform file operations inside other users' home
	 * directories as the owning user.
	 * This allows backing up and restoring root-owned content inside system-user home directories (e.g.
	 * /var/backups), but removes protection against symlinks placed by those users.
	 *
	 * @var boolean
	 */
	public $DisableLinuxSandboxing = false;

	/**
	 * A hash of a hardware-derived secret that the device supplies on every device-scoped API call,
	 * binding the device to its DeviceID.
	 * The server sets it when the device registers, or on first use for devices registered before this
	 * field existed. It is never returned to devices or to the user web interface.
	 * In an admin profile update, an empty value leaves the stored hash unchanged, and
	 * DEVICE_SECRET_HASH_RESET removes it so that the device binds a new secret on its next connection.
	 *
	 * @var string
	 */
	public $DeviceSecretHash = "";

	/**
	 * One of the PASSWORD_FORMAT_ constants
	 *
	 * @var int
	 */
	public $DeviceSecretHashFormat = 0;

	/**
	 * Preserve unknown properties when dealing with future server versions.
	 *
	 * @see DeviceConfig::RemoveUnknownProperties() Remove all unknown properties
	 * @var array
	 */
	private $__unknown_properties = [];

	/**
	 * Replace the content of this DeviceConfig object from a PHP \stdClass.
	 * The data could be supplied from an API call after json_decode(...); or generated manually.
	 *
	 * @param \stdClass $sc Object data as stdClass
	 * @return void
	 */
	protected function inflateFrom(\stdClass $sc)
	{
		if (property_exists($sc, 'FriendlyName')) {
			$this->FriendlyName = (string)($sc->FriendlyName);
		}
		if (property_exists($sc, 'RegistrationTime') && !is_null($sc->RegistrationTime)) {
			$this->RegistrationTime = (int)($sc->RegistrationTime);
		}
		if (property_exists($sc, 'PlatformVersion') && !is_null($sc->PlatformVersion)) {
			if (is_array($sc->PlatformVersion) && count($sc->PlatformVersion) === 0) {
			// Work around edge case in json_decode--json_encode stdClass conversion
				$this->PlatformVersion = \Comet\OSInfo::createFromStdclass(new \stdClass());
			} else {
				$this->PlatformVersion = \Comet\OSInfo::createFromStdclass($sc->PlatformVersion);
			}
		}
		if (property_exists($sc, 'Sources') && !is_null($sc->Sources)) {
			$val_2 = [];
			if ($sc->Sources !== null) {
				foreach($sc->Sources as $k_2 => $v_2) {
					$phpk_2 = (string)($k_2);
					if (is_array($v_2) && count($v_2) === 0) {
					// Work around edge case in json_decode--json_encode stdClass conversion
						$phpv_2 = \Comet\SourceBasicInfo::createFromStdclass(new \stdClass());
					} else {
						$phpv_2 = \Comet\SourceBasicInfo::createFromStdclass($v_2);
					}
					$val_2[$phpk_2] = $phpv_2;
				}
			}
			$this->Sources = $val_2;
		}
		if (property_exists($sc, 'DeviceTimezone') && !is_null($sc->DeviceTimezone)) {
			$this->DeviceTimezone = (string)($sc->DeviceTimezone);
		}
		if (property_exists($sc, 'ClientVersion') && !is_null($sc->ClientVersion)) {
			$this->ClientVersion = (string)($sc->ClientVersion);
		}
		if (property_exists($sc, 'SyncroUUID') && !is_null($sc->SyncroUUID)) {
			$this->SyncroUUID = (string)($sc->SyncroUUID);
		}
		if (property_exists($sc, 'NinjaOneNodeId') && !is_null($sc->NinjaOneNodeId)) {
			$this->NinjaOneNodeId = (int)($sc->NinjaOneNodeId);
		}
		if (property_exists($sc, 'DisableLinuxSandboxing') && !is_null($sc->DisableLinuxSandboxing)) {
			$this->DisableLinuxSandboxing = (bool)($sc->DisableLinuxSandboxing);
		}
		if (property_exists($sc, 'DeviceSecretHash') && !is_null($sc->DeviceSecretHash)) {
			$this->DeviceSecretHash = (string)($sc->DeviceSecretHash);
		}
		if (property_exists($sc, 'DeviceSecretHashFormat') && !is_null($sc->DeviceSecretHashFormat)) {
			$this->DeviceSecretHashFormat = (int)($sc->DeviceSecretHashFormat);
		}
		foreach(get_object_vars($sc) as $k => $v) {
			switch($k) {
			case 'FriendlyName':
			case 'RegistrationTime':
			case 'PlatformVersion':
			case 'Sources':
			case 'DeviceTimezone':
			case 'ClientVersion':
			case 'SyncroUUID':
			case 'NinjaOneNodeId':
			case 'DisableLinuxSandboxing':
			case 'DeviceSecretHash':
			case 'DeviceSecretHashFormat':
				break;
			default:
				$this->__unknown_properties[$k] = $v;
			}
		}
	}

	/**
	 * Coerce a stdClass into a new strongly-typed DeviceConfig object.
	 *
	 * @param \stdClass $sc Object data as stdClass
	 * @return DeviceConfig
	 */
	public static function createFromStdclass(\stdClass $sc): \Comet\DeviceConfig
	{
		$retn = new DeviceConfig();
		$retn->inflateFrom($sc);
		return $retn;
	}

	/**
	 * Coerce a plain PHP array into a new strongly-typed DeviceConfig object.
	 * Because the Comet Server requires strict distinction between empty objects ({}) and arrays ([]),
	 * the result of this method may not be safe to re-submit to the Comet Server.
	 *
	 * @param array $arr Object data as PHP array
	 * @return DeviceConfig
	 */
	public static function createFromArray(array $arr): \Comet\DeviceConfig
	{
		$stdClass = json_decode(json_encode($arr, JSON_UNESCAPED_SLASHES));
		if (is_array($stdClass) && count($stdClass) === 0) {
			$stdClass = new \stdClass();
		}
		return self::createFromStdclass($stdClass);
	}

	/**
	 * Coerce a JSON string into a new strongly-typed DeviceConfig object.
	 *
	 * @param string $JsonString Object data as JSON string
	 * @return DeviceConfig
	 */
	public static function createFromJSON(string $JsonString): \Comet\DeviceConfig
	{
		$decodedJsonObject = json_decode($JsonString); // as stdClass
		if (\json_last_error() != \JSON_ERROR_NONE) {
			throw new \Exception("JSON decode failed: " . \json_last_error_msg(), \json_last_error());
		}
		$retn = new DeviceConfig();
		$retn->inflateFrom($decodedJsonObject);
		return $retn;
	}

	/**
	 * Convert this DeviceConfig object into a plain PHP array.
	 *
	 * Unknown properties may still be represented as \stdClass objects.
	 *
	 * @param bool $for_json_encode Represent key-value maps as \stdClass instead of plain PHP arrays
	 * @return array
	 */
	public function toArray(bool $for_json_encode = false): array
	{
		$ret = [];
		$ret["FriendlyName"] = $this->FriendlyName;
		$ret["RegistrationTime"] = $this->RegistrationTime;
		if ( $this->PlatformVersion === null ) {
			$ret["PlatformVersion"] = $for_json_encode ? (object)[] : [];
		} else {
			$ret["PlatformVersion"] = $this->PlatformVersion->toArray($for_json_encode);
		}
		{
			$c0 = $for_json_encode ? (object)[] : [];
			foreach($this->Sources as $k0 => $v0) {
				$ko_0 = $k0;
				if ( $v0 === null ) {
					$vo_0 = $for_json_encode ? (object)[] : [];
				} else {
					$vo_0 = $v0->toArray($for_json_encode);
				}
				if ($for_json_encode) {
				$c0->{ $ko_0 } = $vo_0;
				} else {
					$c0[ $ko_0 ] = $vo_0;
				}
			}
			$ret["Sources"] = $c0;
		}
		$ret["DeviceTimezone"] = $this->DeviceTimezone;
		$ret["ClientVersion"] = $this->ClientVersion;
		$ret["SyncroUUID"] = $this->SyncroUUID;
		$ret["NinjaOneNodeId"] = $this->NinjaOneNodeId;
		$ret["DisableLinuxSandboxing"] = $this->DisableLinuxSandboxing;
		$ret["DeviceSecretHash"] = $this->DeviceSecretHash;
		$ret["DeviceSecretHashFormat"] = $this->DeviceSecretHashFormat;

		// Reinstate unknown properties from future server versions
		foreach($this->__unknown_properties as $k => $v) {
			$ret[$k] = $v;
		}

		return $ret;
	}

	/**
	 * Convert this object to a JSON string.
	 * The result is suitable to submit to the Comet Server API.
	 *
	 * @return string
	 */
	public function toJSON(): string
	{
		$arr = $this->toArray(true);
		if (count($arr) === 0) {
			return "{}"; // object
		} else {
			return json_encode($arr, JSON_UNESCAPED_SLASHES);
		}
	}

	/**
	 * Convert this object to a PHP \stdClass.
	 * This may be a more convenient format for working with unknown class properties.
	 *
	 * @return \stdClass
	 */
	public function toStdClass(): \stdClass
	{
		$arr = $this->toArray(false);
		if (count($arr) === 0) {
			return new \stdClass();
		} else {
			return json_decode(json_encode($arr, JSON_UNESCAPED_SLASHES));
		}
	}

	/**
	 * Erase any preserved object properties that are unknown to this Comet Server SDK.
	 *
	 * @return void
	 */
	public function RemoveUnknownProperties()
	{
		$this->__unknown_properties = [];
		if ($this->PlatformVersion !== null) {
			$this->PlatformVersion->RemoveUnknownProperties();
		}
	}

}

