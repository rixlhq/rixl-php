<?php

namespace Rixl\Sdk\Models\Project\V1;

use Microsoft\Kiota\Abstractions\Enum;

class CustomDomainState extends Enum {
    public const C_U_S_T_O_M__D_O_M_A_I_N__S_T_A_T_E__U_N_S_P_E_C_I_F_I_E_D = "CUSTOM_DOMAIN_STATE_UNSPECIFIED";
    public const C_U_S_T_O_M__D_O_M_A_I_N__S_T_A_T_E__P_E_N_D_I_N_G = "CUSTOM_DOMAIN_STATE_PENDING";
    public const C_U_S_T_O_M__D_O_M_A_I_N__S_T_A_T_E__V_E_R_I_F_Y_I_N_G = "CUSTOM_DOMAIN_STATE_VERIFYING";
    public const C_U_S_T_O_M__D_O_M_A_I_N__S_T_A_T_E__A_C_T_I_V_E = "CUSTOM_DOMAIN_STATE_ACTIVE";
    public const C_U_S_T_O_M__D_O_M_A_I_N__S_T_A_T_E__F_A_I_L_E_D = "CUSTOM_DOMAIN_STATE_FAILED";
}
