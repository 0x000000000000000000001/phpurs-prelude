<?php

$exports['ordIntImpl'] = function ($lt, $eq, $gt) {
    static $std = null;
    if (
        \class_exists(\Data\Ordering\Data_Ordering_LT::class, false) &&
        $lt === \Data\Ordering\Data_Ordering_LT::$instance &&
        $eq === \Data\Ordering\Data_Ordering_EQ::$instance &&
        $gt === \Data\Ordering\Data_Ordering_GT::$instance
    ) {
        if ($std === null) {
            $std = static function ($x, $y = null) use ($lt, $eq, $gt) {
                if (\func_num_args() < 2) {
                    return static function ($y) use ($lt, $eq, $gt, $x) {
                        return $x < $y ? $lt : ($x === $y ? $eq : $gt);
                    };
                }
                return $x < $y ? $lt : ($x === $y ? $eq : $gt);
            };
            $GLOBALS['__phpurs_ord_int_cmp'] = $std;
        }
        return $std;
    }
    return static function ($x, $y = null) use ($lt, $eq, $gt) {
        if (\func_num_args() < 2) {
            return static function ($y) use ($lt, $eq, $gt, $x) {
                return $x < $y ? $lt : ($x === $y ? $eq : $gt);
            };
        }
        return $x < $y ? $lt : ($x === $y ? $eq : $gt);
    };
};
$exports['ordStringImpl'] = function ($lt, $eq, $gt) {
    static $std = null;
    if (
        \class_exists(\Data\Ordering\Data_Ordering_LT::class, false) &&
        $lt === \Data\Ordering\Data_Ordering_LT::$instance &&
        $eq === \Data\Ordering\Data_Ordering_EQ::$instance &&
        $gt === \Data\Ordering\Data_Ordering_GT::$instance
    ) {
        if ($std === null) {
            $std = static function ($x, $y = null) use ($lt, $eq, $gt) {
                if (\func_num_args() < 2) {
                    return static function ($y) use ($lt, $eq, $gt, $x) {
                        return $x < $y ? $lt : ($x === $y ? $eq : $gt);
                    };
                }
                return $x < $y ? $lt : ($x === $y ? $eq : $gt);
            };
            $GLOBALS['__phpurs_ord_str_cmp'] = $std;
        }
        return $std;
    }
    return static function ($x, $y = null) use ($lt, $eq, $gt) {
        if (\func_num_args() < 2) {
            return static function ($y) use ($lt, $eq, $gt, $x) {
                return $x < $y ? $lt : ($x === $y ? $eq : $gt);
            };
        }
        return $x < $y ? $lt : ($x === $y ? $eq : $gt);
    };
};
$exports['ordNumberImpl'] = function ($lt, $eq, $gt) {
    static $std = null;
    if (
        \class_exists(\Data\Ordering\Data_Ordering_LT::class, false) &&
        $lt === \Data\Ordering\Data_Ordering_LT::$instance &&
        $eq === \Data\Ordering\Data_Ordering_EQ::$instance &&
        $gt === \Data\Ordering\Data_Ordering_GT::$instance
    ) {
        if ($std === null) {
            $std = static function ($x, $y = null) use ($lt, $eq, $gt) {
                if (\func_num_args() < 2) {
                    return static function ($y) use ($lt, $eq, $gt, $x) {
                        return (float) $x < (float) $y
                            ? $lt
                            : ((float) $x === (float) $y
                                ? $eq
                                : $gt);
                    };
                }
                return (float) $x < (float) $y ? $lt : ((float) $x === (float) $y ? $eq : $gt);
            };
        }
        return $std;
    }
    return static function ($x, $y = null) use ($lt, $eq, $gt) {
        if (\func_num_args() < 2) {
            return static function ($y) use ($lt, $eq, $gt, $x) {
                return (float) $x < (float) $y ? $lt : ((float) $x === (float) $y ? $eq : $gt);
            };
        }
        return (float) $x < (float) $y ? $lt : ((float) $x === (float) $y ? $eq : $gt);
    };
};
$exports['ordCharImpl'] = function ($lt, $eq, $gt) {
    static $std = null;
    if (
        \class_exists(\Data\Ordering\Data_Ordering_LT::class, false) &&
        $lt === \Data\Ordering\Data_Ordering_LT::$instance &&
        $eq === \Data\Ordering\Data_Ordering_EQ::$instance &&
        $gt === \Data\Ordering\Data_Ordering_GT::$instance
    ) {
        if ($std === null) {
            $std = static function ($x, $y = null) use ($lt, $eq, $gt) {
                if (\func_num_args() < 2) {
                    return static function ($y) use ($lt, $eq, $gt, $x) {
                        return $x < $y ? $lt : ($x === $y ? $eq : $gt);
                    };
                }
                return $x < $y ? $lt : ($x === $y ? $eq : $gt);
            };
            $GLOBALS['__phpurs_ord_char_cmp'] = $std;
        }
        return $std;
    }
    return static function ($x, $y = null) use ($lt, $eq, $gt) {
        if (\func_num_args() < 2) {
            return static function ($y) use ($lt, $eq, $gt, $x) {
                return $x < $y ? $lt : ($x === $y ? $eq : $gt);
            };
        }
        return $x < $y ? $lt : ($x === $y ? $eq : $gt);
    };
};
$exports['ordBooleanImpl'] = function ($lt, $eq, $gt) {
    static $std = null;
    if (
        \class_exists(\Data\Ordering\Data_Ordering_LT::class, false) &&
        $lt === \Data\Ordering\Data_Ordering_LT::$instance &&
        $eq === \Data\Ordering\Data_Ordering_EQ::$instance &&
        $gt === \Data\Ordering\Data_Ordering_GT::$instance
    ) {
        if ($std === null) {
            $std = static function ($x, $y = null) use ($lt, $eq, $gt) {
                if (\func_num_args() < 2) {
                    return static function ($y) use ($lt, $eq, $gt, $x) {
                        return $x < $y ? $lt : ($x === $y ? $eq : $gt);
                    };
                }
                return $x < $y ? $lt : ($x === $y ? $eq : $gt);
            };
            $GLOBALS['__phpurs_ord_bool_cmp'] = $std;
        }
        return $std;
    }
    return static function ($x, $y = null) use ($lt, $eq, $gt) {
        if (\func_num_args() < 2) {
            return static function ($y) use ($lt, $eq, $gt, $x) {
                return $x < $y ? $lt : ($x === $y ? $eq : $gt);
            };
        }
        return $x < $y ? $lt : ($x === $y ? $eq : $gt);
    };
};

$ordArrayImpl = function ($f, $xs, $ys) {
    $i = 0;
    $xlen = \count($xs);
    $ylen = \count($ys);
    while ($i < $xlen && $i < $ylen) {
        $x = $xs[$i];
        $y = $ys[$i];
        $o = $f($x, $y);
        if ($o !== 0) {
            return $o;
        }
        $i++;
    }
    if ($xlen === $ylen) {
        return 0;
    } elseif ($xlen > $ylen) {
        return -1;
    } else {
        return 1;
    }
};

$exports['ordArrayImpl'] = $ordArrayImpl;
return $exports;
