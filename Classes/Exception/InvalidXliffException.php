<?php

/*
 * SPDX-License-Identifier: GPL-2.0-or-later
 * SPDX-FileCopyrightText: Lufox Digital GmbH
 */

declare(strict_types=1);

namespace Netresearch\NrXliffStreaming\Exception;

use RuntimeException;

/**
 * Exception thrown when XLIFF content is malformed or invalid.
 *
 * @author Lufox Digital GmbH
 */
final class InvalidXliffException extends RuntimeException {}
