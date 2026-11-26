import AdminController from './AdminController'
import LoginController from './LoginController'
import DashboardController from './DashboardController'
import ProfileController from './ProfileController'
import PropertyController from './PropertyController'
import ImageController from './ImageController'
import PricingDetailController from './PricingDetailController'
import AmenityController from './AmenityController'
import PropertyMessageController from './PropertyMessageController'
import InquiryController from './InquiryController'
import ContactMessageController from './ContactMessageController'
import SubscriberController from './SubscriberController'

const Admin = {
    AdminController: Object.assign(AdminController, AdminController),
    LoginController: Object.assign(LoginController, LoginController),
    DashboardController: Object.assign(DashboardController, DashboardController),
    ProfileController: Object.assign(ProfileController, ProfileController),
    PropertyController: Object.assign(PropertyController, PropertyController),
    ImageController: Object.assign(ImageController, ImageController),
    PricingDetailController: Object.assign(PricingDetailController, PricingDetailController),
    AmenityController: Object.assign(AmenityController, AmenityController),
    PropertyMessageController: Object.assign(PropertyMessageController, PropertyMessageController),
    InquiryController: Object.assign(InquiryController, InquiryController),
    ContactMessageController: Object.assign(ContactMessageController, ContactMessageController),
    SubscriberController: Object.assign(SubscriberController, SubscriberController),
}

export default Admin