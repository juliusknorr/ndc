install:
	composer install
	composer run build
	cp ndc.phar ~/.bin/ndc
