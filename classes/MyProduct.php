<?php


/**
 * Solely for testing; just put it with the regular classes.
 */
class MyProduct {
	private ?int $ID = NULL;
	private ?string $title = NULL;
	private ?string $price = NULL;
	public  bool $is_promo = FALSE;

	function __construct( array $data ) {
		$this->ID = $data['ID'] ?? NULL;
		$this->title = $data['title'] ?? NULL;
		$this->price = $data['price'] ?? NULL;
		
		if (is_bool($data['is_promo'] ?? NULL)) {
			$this->is_promo = $data['is_promo'];
		}
	}
}

