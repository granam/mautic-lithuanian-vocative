BUNDLE = GranamLithuanianVocativeBundle
CORE_VERSION = 1.0.4
CORE_DIR ?= var/core-$(CORE_VERSION)

include $(CORE_DIR)/tools/plugin.mk

var/core-$(CORE_VERSION)/tools/plugin.mk:
	git clone --quiet --depth 1 --branch $(CORE_VERSION) https://github.com/granam/mautic-vocative-core.git var/core-$(CORE_VERSION)

# The license has to stay with the copy.
LIBRARY_SOURCE = $(CELL_DIR)/vendor/granam/lithuanian-vocative
library::
	$(BUNDLE_LIBRARY) $(LIBRARY_SOURCE)/src 'Granam\LithuanianVocative' Library '$(BUNDLE_NAMESPACE)\Library' \
		LithuanianName.php Gender.php
	cp $(LIBRARY_SOURCE)/LICENSE Library/
