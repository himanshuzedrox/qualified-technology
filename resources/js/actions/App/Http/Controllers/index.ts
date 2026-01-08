import RegisterController from './RegisterController'
import LoginController from './LoginController'
import ResetPasswordController from './ResetPasswordController'
import LogoutController from './LogoutController'
import DashboardController from './DashboardController'
import AccountController from './AccountController'
import EmailVerificationController from './EmailVerificationController'
import ItemsController from './ItemsController'

const Controllers = {
    RegisterController: Object.assign(RegisterController, RegisterController),
    LoginController: Object.assign(LoginController, LoginController),
    ResetPasswordController: Object.assign(ResetPasswordController, ResetPasswordController),
    LogoutController: Object.assign(LogoutController, LogoutController),
    DashboardController: Object.assign(DashboardController, DashboardController),
    AccountController: Object.assign(AccountController, AccountController),
    EmailVerificationController: Object.assign(EmailVerificationController, EmailVerificationController),
    ItemsController: Object.assign(ItemsController, ItemsController),
}

export default Controllers