<?php

declare(strict_types=1);

namespace mirzaev\currencies;

// Library for languages
use	mirzaev\languages\language;

/**
 * Types of currencies by ISO 4217 standart
 *
 * @package mirzaev\currencies
 *
 * @license http://www.wtfpl.net/ Do What The Fuck You Want To Public License
 * @author Arsen Mirzaev Tatyano-Muradovich <arsen@mirzaev.sexy>
 */
enum currency: string
{
	case usd = 'USD';
	case rub = 'RUB';

	/**
   * Label
   *
	 * Initialize label of the currency
	 *
	 * @param language|null $language Language into which to translate
	 *
	 * @return string Translated label of the currency
	 *
	 * @todo
	 * 1. More currencies
	 * 2. suck my bolls
	 * 3. Cases???
	 */
	public function label(?language $language = language::en): string
	{
		// Exit (success)
		return match ($this) {
			currency::usd => match ($language) {
				language::en => 'Dollar',
				language::ru => 'Доллар'
			},
			currency::rub => match ($language) {
				language::en => 'Ruble',
				language::ru => 'Рубль'
			}
		};
	}

	/**
	 * Symbol
   *
	 * Initialize symbol of the currency
	 *
	 * @return string Symbol of the currency
	 *
	 * @todo
	 * 1. More currencies
	 */
	public function symbol(): string
	{
		// Exit (success)
		return match ($this) {
			currency::usd => '$',
			currency::rub => '₽' 
		};
	}
}

