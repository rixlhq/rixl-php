<?php

namespace Rixl\Sdk\Models\Apikeys\V1;

use Microsoft\Kiota\Abstractions\Enum;

class SecretState extends Enum {
    public const S_E_C_R_E_T__S_T_A_T_E__U_N_S_P_E_C_I_F_I_E_D = "SECRET_STATE_UNSPECIFIED";
    public const S_E_C_R_E_T__S_T_A_T_E__S_I_N_G_L_E = "SECRET_STATE_SINGLE";
    public const S_E_C_R_E_T__S_T_A_T_E__O_V_E_R_L_A_P = "SECRET_STATE_OVERLAP";
}
